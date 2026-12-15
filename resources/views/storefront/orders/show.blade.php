@extends('layouts.app')

@section('title', $order->order_code.' — ATELIER VÉRON')

@section('content')
    <section class="max-w-4xl mx-auto px-6 py-12 lg:py-16 flex flex-col gap-8">
        <div class="flex items-center justify-between border-b border-light-outline-variant pb-6">
            <div>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Order Detail</span>
                <h1 class="font-headline text-headline-lg text-light-on-surface font-mono">{{ $order->order_code }}</h1>
            </div>
            <a href="{{ route('orders.index') }}" class="font-label text-label-sm uppercase underline">Back to My Orders</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-2 text-sm">
                <h2 class="font-label text-label-sm uppercase text-light-on-surface-variant mb-2">Order Status</h2>
                <div>Status: <span class="font-mono uppercase font-medium">{{ $order->status }}</span></div>
                <div>Payment Method: <span class="font-mono uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span></div>
                <div>Payment Status: <span class="font-mono uppercase">{{ str_replace('_', ' ', $order->payment_status) }}</span></div>
                <div>Order Date: <span class="font-mono">{{ $order->order_date->format('d M Y, H:i') }}</span></div>
            </div>

            <div class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-2 text-sm">
                <h2 class="font-label text-label-sm uppercase text-light-on-surface-variant mb-2">Shipping Details</h2>
                <div class="font-title">{{ $order->shipping_name }}</div>
                <div class="font-mono">{{ $order->shipping_phone }}</div>
                <div class="text-light-on-surface-variant">{{ $order->shipping_address }}</div>
                @if ($order->notes)
                    <div class="pt-2 text-xs text-light-on-surface-variant">Notes: {{ $order->notes }}</div>
                @endif
            </div>
        </div>

        <div class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-light-on-surface border-b border-light-outline-variant pb-3">Items</h2>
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
            <div class="flex items-center justify-between pt-2 font-title text-title-md">
                <span>Total</span>
                <span class="font-mono tabular-nums">${{ number_format((float) $order->total_amount, 2) }}</span>
            </div>
        </div>
    </section>
@endsection
