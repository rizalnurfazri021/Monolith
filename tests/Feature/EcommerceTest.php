<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EcommerceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Category $category;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@atelierveron.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@atelierveron.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->category = Category::create([
            'name' => 'Outerwear',
            'slug' => 'outerwear',
            'description' => 'Coats and jackets',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'brand' => 'Maison Margiela',
            'name' => 'Wool Trench',
            'slug' => 'maison-margiela-wool-trench',
            'description' => 'Heavyweight wool trench.',
            'price' => 1000.00,
            'stock' => 5,
            'sizes' => '46,48,50',
        ]);
    }

    public function test_storefront_pages_render_successfully(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('ATELIER VÉRON');
        $this->get(route('catalog'))->assertOk()->assertSee('Wool Trench');
        $this->get(route('products.show', $this->product))->assertOk()->assertSee('Maison Margiela');
    }

    public function test_authentication_and_role_authorization(): void
    {
        // Unauthenticated redirects to login
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
        $this->get(route('orders.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        // Flush intended URL before testing customer login redirect
        session()->forget('url.intended');

        // Invalid login fails
        $this->post(route('login.attempt'), [
            'email' => $this->customer->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        // Valid customer login succeeds and blocks admin routes with 403
        $this->post(route('login.attempt'), [
            'email' => $this->customer->email,
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->get(route('admin.dashboard'))->assertForbidden();

        // Logout clears authentication
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        // Admin login reaches dashboard
        $this->post(route('login.attempt'), [
            'email' => $this->admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_category_and_product_crud_with_validation(): void
    {
        $this->actingAs($this->admin);

        // Create category
        $this->post(route('admin.categories.store'), [
            'name' => 'Knitwear',
            'description' => 'Merino knits',
        ])->assertRedirect(route('admin.categories.index'));

        $knitwear = Category::where('name', 'Knitwear')->firstOrFail();

        // Update category (unique ignores self)
        $this->put(route('admin.categories.update', $knitwear), [
            'name' => 'Knitwear',
            'description' => 'Updated description',
        ])->assertRedirect(route('admin.categories.index'));

        // Cannot delete category with products
        $this->delete(route('admin.categories.destroy', $this->category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $this->category->id]);

        // Can delete empty category
        $this->delete(route('admin.categories.destroy', $knitwear))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $knitwear->id]);

        // Negative price/stock rejected
        $this->post(route('admin.products.store'), [
            'category_id' => $this->category->id,
            'brand' => 'Lemaire',
            'name' => 'Invalid Item',
            'price' => -50,
            'stock' => -1,
        ])->assertSessionHasErrors(['price', 'stock']);

        // Valid product creation with image upload (real 1x1 PNG bytes, no GD required)
        Storage::fake('public');
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $this->post(route('admin.products.store'), [
            'category_id' => $this->category->id,
            'brand' => 'Lemaire',
            'name' => 'Merino Polo',
            'price' => 740,
            'stock' => 4,
            'sizes' => 'S,M,L',
            'image_file' => UploadedFile::fake()->createWithContent('polo.png', $pngBytes),
        ])->assertRedirect(route('admin.products.index'));

        $polo = Product::where('name', 'Merino Polo')->firstOrFail();
        $this->assertNotNull($polo->image);
        Storage::disk('public')->assertExists($polo->image);

        // Delete unused product
        $this->delete(route('admin.products.destroy', $polo))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $polo->id]);
    }

    public function test_cart_checkout_and_idempotent_cancellation(): void
    {
        // Reject quantity > stock
        $this->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'size' => '48',
            'quantity' => 99,
        ])->assertSessionHas('error');

        // Reject invalid quantity (0)
        $this->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'size' => '48',
            'quantity' => 0,
        ])->assertSessionHasErrors('quantity');

        // Add valid quantity
        $this->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'size' => '48',
            'quantity' => 2,
        ])->assertSessionHas('success');

        $this->actingAs($this->customer);

        // Place order
        $response = $this->post(route('checkout.store'), [
            'shipping_name' => 'Camille Laurent',
            'shipping_phone' => '+628123456789',
            'shipping_address' => 'Jl. Sudirman No. 10, Jakarta',
            'payment_method' => Order::METHOD_BANK_TRANSFER,
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('orders.confirmation', $order));

        // Verify order totals calculated from DB, stock decremented, cart cleared
        $this->assertEquals('2000.00', $order->total_amount);
        $this->assertEquals(3, $this->product->fresh()->stock);
        $this->assertEmpty(session('cart', []));

        // Another customer cannot view this order
        $otherCustomer = User::create([
            'name' => 'Other User',
            'email' => 'other@atelierveron.test',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_CUSTOMER,
        ]);
        $this->actingAs($otherCustomer)
            ->get(route('orders.show', $order))
            ->assertForbidden();

        // Admin cancels order -> stock restored once
        $this->actingAs($this->admin);
        $this->patch(route('admin.orders.update', $order), [
            'status' => Order::STATUS_CANCELLED,
            'payment_status' => Order::PAYMENT_UNPAID,
        ])->assertRedirect(route('admin.orders.show', $order));

        $this->assertEquals(5, $this->product->fresh()->stock);
        $this->assertTrue($order->fresh()->stock_restored);

        // Updating cancelled order again does NOT restore stock a second time
        $this->patch(route('admin.orders.update', $order), [
            'status' => Order::STATUS_CANCELLED,
            'payment_status' => Order::PAYMENT_UNPAID,
        ])->assertRedirect(route('admin.orders.show', $order));

        $this->assertEquals(5, $this->product->fresh()->stock);
    }
}
