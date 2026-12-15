@extends('layouts.admin')

@section('title', $order->order_code.' — Admin | ATELIER VÉRON')

@section('content')
    <div class="max-w-4xl flex flex-col gap-8">
        <div class="border-b border-light-outline-variant pb-4 flex items-center justify-between">
            <div>
                <span class="font-label text-xs uppercase tracking-widest text-light-on-surface-variant">Order Management</span>
                <h1 class="font-headline text-3xl font-mono mt-1">{{ $order->order_code }}</h1>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="font-label text-xs uppercase underline">Back to Orders</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-2 text-sm">
                <h2 class="font-label text-xs uppercase text-light-on-surface-variant mb-1">Customer &amp; Shipping</h2>
                <div class="font-medium">{{ $order->shipping_name }} ({{ $order->user?->email }})</div>
                <div class="font-mono">{{ $order->shipping_phone }}</div>
                <div class="text-light-on-surface-variant">{{ $order->shipping_address }}</div>
                <div class="pt-2">Method: <span class="font-mono uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span></div>
                @if ($order->notes)
                    <div class="text-xs text-light-on-surface-variant">Notes: {{ $order->notes }}</div>
                @endif
            </div>

            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-4">
                @csrf
                @method('PATCH')

                <h2 class="font-label text-xs uppercase text-light-on-surface-variant">Update Status</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="status" class="font-label text-xs uppercase">Order Status</label>
                    <select id="status" name="status" class="border border-light-outline-variant px-3 py-2 text-sm font-mono uppercase">
                        @foreach ($order->allowedNextStatuses() as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ strtoupper($status) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="payment_status" class="font-label text-xs uppercase">Payment Status</label>
                    <select id="payment_status" name="payment_status" class="border border-light-outline-variant px-3 py-2 text-sm font-mono uppercase">
                        @foreach (\App\Models\Order::paymentStatuses() as $payStatus)
                            <option value="{{ $payStatus }}" @selected($order->payment_status === $payStatus)>{{ strtoupper(str_replace('_', ' ', $payStatus)) }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-light-primary text-light-on-primary py-2.5 font-label text-xs uppercase tracking-wider">
                    Save Order Status
                </button>
            </form>
        </div>

        <div class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-4">
            <h2 class="font-headline text-xl border-b border-light-outline-variant pb-3">Line Items</h2>
            @foreach ($order->items as $item)
                <div class="flex items-center justify-between py-2 border-b border-light-outline-variant/50 text-sm">
                    <div>
                        <div class="font-medium">{{ $item->product?->brand }} — {{ $item->product?->name }}</div>
                        <div class="font-mono text-xs text-light-on-surface-variant">
                            Size {{ $item->size }} · Qty {{ $item->quantity }} × ${{ number_format((float) $item->unit_price, 2) }}
                        </div>
                    </div>
                    <span class="font-mono">${{ number_format((float) $item->subtotal, 2) }}</span>
                </div>
            @endforeach
            <div class="flex items-center justify-between pt-2 font-medium">
                <span>Order Total</span>
                <span class="font-mono">${{ number_format((float) $order->total_amount, 2) }}</span>
            </div>
        </div>
    </div>
@endsection
