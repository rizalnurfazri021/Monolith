<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(CartController $cartController): View|RedirectResponse
    {
        $summary = $cartController->buildCartSummary();

        if ($summary['items'] === []) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        return view('storefront.checkout', $summary);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        if ($cart === []) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:120'],
            'shipping_phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in([Order::METHOD_BANK_TRANSFER, Order::METHOD_COD])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $order = DB::transaction(function () use ($request, $cart, $validated): Order {
                $productIds = array_unique(array_column($cart, 'product_id'));
                sort($productIds);

                // Lock all involved product rows in deterministic order to prevent race conditions.
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $requestedPerProduct = [];
                foreach ($cart as $entry) {
                    $pid = (int) $entry['product_id'];
                    $qty = (int) $entry['quantity'];
                    if ($qty < 1) {
                        throw new RuntimeException('Invalid quantity in shopping bag.');
                    }
                    $requestedPerProduct[$pid] = ($requestedPerProduct[$pid] ?? 0) + $qty;
                }

                foreach ($requestedPerProduct as $pid => $totalQty) {
                    $product = $lockedProducts->get($pid);
                    if (! $product) {
                        throw new RuntimeException('One or more items in your bag are no longer available.');
                    }
                    if ($totalQty > $product->stock) {
                        throw new RuntimeException(
                            "Insufficient stock for {$product->brand} — {$product->name}. Available: {$product->stock}."
                        );
                    }
                }

                $totalAmount = 0.0;
                $lineItemsData = [];

                foreach ($cart as $entry) {
                    $product = $lockedProducts->get((int) $entry['product_id']);
                    $quantity = (int) $entry['quantity'];
                    $unitPrice = (float) $product->price;
                    $subtotal = $unitPrice * $quantity;
                    $totalAmount += $subtotal;

                    $lineItemsData[] = [
                        'product_id' => $product->id,
                        'size' => $entry['size'],
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'subtotal' => $subtotal,
                    ];

                    $product->decrement('stock', $quantity);
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'order_code' => 'AV-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
                    'order_date' => now(),
                    'total_amount' => $totalAmount,
                    'status' => Order::STATUS_PENDING,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => Order::PAYMENT_UNPAID,
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'notes' => $validated['notes'] ?? null,
                    'stock_restored' => false,
                ]);

                foreach ($lineItemsData as $itemData) {
                    $order->items()->create($itemData);
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()
            ->route('orders.confirmation', $order)
            ->with('success', 'Your order has been placed successfully.');
    }
}
