@extends('layouts.app')

@section('title', 'Order Confirmed — ATELIER VÉRON')

@section('content')
    <section class="max-w-3xl mx-auto px-6 py-16 flex flex-col gap-8">
        <div class="border border-light-outline-variant bg-light-surface-bright p-8 flex flex-col gap-4">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Order Confirmation</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Thank you, {{ $order->shipping_name }}</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Your order <span class="font-mono text-light-on-surface font-medium">{{ $order->order_code }}</span> has been recorded.
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-light-outline-variant text-sm">
                <div>
                    <div class="font-label text-label-sm uppercase text-light-on-surface-variant">Status</div>
                    <div class="font-mono uppercase mt-1">{{ $order->status }}</div>
                </div>
                <div>
                    <div class="font-label text-label-sm uppercase text-light-on-surface-variant">Payment</div>
                    <div class="font-mono uppercase mt-1">{{ str_replace('_', ' ', $order->payment_status) }}</div>
                </div>
                <div>
                    <div class="font-label text-label-sm uppercase text-light-on-surface-variant">Method</div>
                    <div class="font-mono uppercase mt-1">{{ str_replace('_', ' ', $order->payment_method) }}</div>
                </div>
                <div>
                    <div class="font-label text-label-sm uppercase text-light-on-surface-variant">Total</div>
                    <div class="font-mono mt-1">${{ number_format((float) $order->total_amount, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="border border-light-outline-variant bg-light-surface-bright p-8 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-light-on-surface border-b border-light-outline-variant pb-3">Items Ordered</h2>
            @foreach ($order->items as $item)
                <div class="flex items-center justify-between py-2 border-b border-light-outline-variant/50 text-sm">
                    <div>
                        <div class="font-title">{{ $item->product?->brand }} — {{ $item->product?->name }}</div>
                        <div class="font-mono text-xs text-light-on-surface-variant">
                            Size {{ $item->size }} · Qty {{ $item->quantity }} × ${{ number_format((float) $item->unit_price, 2) }}
                        </div>
                    </div>
                    <span class="font-mono tabular-nums">${{ number_format((float) $item->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('orders.index') }}" class="border border-light-outline-variant px-6 py-3 font-label text-label-sm uppercase hover:border-light-on-surface">
                View All My Orders
            </a>
            <a href="{{ route('catalog') }}" class="bg-light-primary text-light-on-primary px-6 py-3 font-label text-label-sm uppercase">
                Continue Shopping
            </a>
        </div>
    </section>
@endsection
