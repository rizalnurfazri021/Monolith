<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('user')->withCount('items')->latest('order_date');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $allowedStatuses = $order->allowedNextStatuses();

        $validated = $request->validate([
            'status' => ['required', Rule::in($allowedStatuses)],
            'payment_status' => ['required', Rule::in(Order::paymentStatuses())],
        ]);

        DB::transaction(function () use ($order, $validated): void {
            $lockedOrder = Order::with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['status'];

            // Restore stock idempotently when cancelling an order that has not yet restored stock.
            if ($newStatus === Order::STATUS_CANCELLED && ! $lockedOrder->stock_restored) {
                $productIds = $lockedOrder->items->pluck('product_id')->unique()->sort()->values()->all();
                $lockedProducts = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($lockedOrder->items as $item) {
                    $product = $lockedProducts->get($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }

                $lockedOrder->stock_restored = true;
            }

            $lockedOrder->status = $newStatus;
            $lockedOrder->payment_status = $validated['payment_status'];
            $lockedOrder->save();
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }
}
