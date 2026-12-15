@extends('layouts.admin')

@section('title', 'Orders — Admin | ATELIER VÉRON')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-light-outline-variant pb-5">
            <div>
                <span class="font-label text-xs uppercase tracking-widest text-light-on-surface-variant">Fulfillment</span>
                <h1 class="font-headline text-3xl text-light-on-surface mt-1">Customer Orders</h1>
            </div>

            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="border border-light-outline-variant bg-light-surface-bright px-3 py-2 text-sm">
                    <option value="">All Statuses</option>
                    @foreach (\App\Models\Order::statuses() as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ strtoupper($status) }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if ($orders->isEmpty())
            <div class="border border-light-outline-variant bg-light-surface-bright p-10 text-center text-sm text-light-on-surface-variant">
                No orders found.
            </div>
        @else
            <div class="border border-light-outline-variant bg-light-surface-bright overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-xs uppercase text-light-on-surface-variant">
                            <th class="px-5 py-3.5">Order Code</th>
                            <th class="px-5 py-3.5">Customer</th>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Payment</th>
                            <th class="px-5 py-3.5 text-right">Total</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="px-5 py-4 font-mono">{{ $order->order_code }}</td>
                                <td class="px-5 py-4">{{ $order->user?->name ?? $order->shipping_name }}</td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $order->order_date->format('d M Y, H:i') }}</td>
                                <td class="px-5 py-4 font-mono text-xs uppercase">{{ $order->status }}</td>
                                <td class="px-5 py-4 font-mono text-xs uppercase">{{ str_replace('_', ' ', $order->payment_status) }}</td>
                                <td class="px-5 py-4 font-mono text-right">${{ number_format((float) $order->total_amount, 2) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-label text-xs uppercase underline">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
