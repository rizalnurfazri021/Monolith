<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartData = $this->buildCartSummary();

        return view('storefront.cart', $cartData);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:30'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $allowedSizes = $product->sizeList();
        $size = $validated['size'] ?: $allowedSizes[0];

        if (! in_array($size, $allowedSizes, true)) {
            return back()->with('error', 'Selected size is not available for this piece.');
        }

        if ($product->stock < 1) {
            return back()->with('error', "{$product->brand} — {$product->name} is currently out of stock.");
        }

        $cart = session('cart', []);
        $itemKey = $this->makeItemKey($product->id, $size);

        $currentTotalForProduct = $this->totalQuantityForProduct($cart, $product->id);
        $newTotalForProduct = $currentTotalForProduct + (int) $validated['quantity'];

        if ($newTotalForProduct > $product->stock) {
            return back()->with(
                'error',
                "Only {$product->stock} unit(s) available for {$product->brand} — {$product->name}."
            );
        }

        $existingQty = $cart[$itemKey]['quantity'] ?? 0;
        $cart[$itemKey] = [
            'product_id' => $product->id,
            'size' => $size,
            'quantity' => $existingQty + (int) $validated['quantity'],
        ];

        session(['cart' => $cart]);

        return back()->with('success', "Added {$product->brand} ({$size}) to your shopping bag.");
    }

    public function update(Request $request, string $itemKey): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);

        if (! isset($cart[$itemKey])) {
            return redirect()->route('cart.index')->with('error', 'Cart item not found.');
        }

        $product = Product::find($cart[$itemKey]['product_id']);
        if (! $product) {
            unset($cart[$itemKey]);
            session(['cart' => $cart]);

            return redirect()->route('cart.index')->with('error', 'That product is no longer available.');
        }

        $otherSizesQty = $this->totalQuantityForProduct($cart, $product->id, $itemKey);
        $requestedTotal = $otherSizesQty + (int) $validated['quantity'];

        if ($requestedTotal > $product->stock) {
            return redirect()->route('cart.index')->with(
                'error',
                "Requested quantity exceeds available stock ({$product->stock}) for {$product->brand} — {$product->name}."
            );
        }

        $cart[$itemKey]['quantity'] = (int) $validated['quantity'];
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Shopping bag updated.');
    }

    public function remove(string $itemKey): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$itemKey]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item removed from your shopping bag.');
    }

    /**
     * Build a server-verified cart summary using live database prices and stock.
     *
     * @return array{items: array<int, array<string, mixed>>, total: float, totalCount: int}
     */
    public function buildCartSummary(): array
    {
        $cart = session('cart', []);
        if ($cart === []) {
            return ['items' => [], 'total' => 0.0, 'totalCount' => 0];
        }

        $productIds = array_unique(array_column($cart, 'product_id'));
        $products = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');

        $items = [];
        $total = 0.0;
        $totalCount = 0;

        foreach ($cart as $itemKey => $entry) {
            $product = $products->get($entry['product_id']);
            if (! $product) {
                continue;
            }

            $quantity = (int) $entry['quantity'];
            $unitPrice = (float) $product->price;
            $subtotal = $unitPrice * $quantity;
            $total += $subtotal;
            $totalCount += $quantity;

            $items[] = [
                'key' => $itemKey,
                'product' => $product,
                'size' => $entry['size'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];
        }

        return [
            'items' => $items,
            'total' => $total,
            'totalCount' => $totalCount,
        ];
    }

    private function makeItemKey(int $productId, string $size): string
    {
        return $productId.'_'.preg_replace('/[^A-Za-z0-9\-]/', '', $size);
    }

    private function totalQuantityForProduct(array $cart, int $productId, ?string $excludeKey = null): int
    {
        $sum = 0;
        foreach ($cart as $key => $entry) {
            if ($excludeKey !== null && $key === $excludeKey) {
                continue;
            }
            if ((int) ($entry['product_id'] ?? 0) === $productId) {
                $sum += (int) ($entry['quantity'] ?? 0);
            }
        }

        return $sum;
    }
}
