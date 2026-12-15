@extends('layouts.app')

@section('title', 'My Orders — ATELIER VÉRON')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16 flex flex-col gap-8">
        <div class="border-b border-light-outline-variant pb-6">
            <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Account</span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">My Orders</h1>
        </div>

        @if ($orders->isEmpty())
            <div class="border border-light-outline-variant bg-light-surface-bright p-12 text-center flex flex-col items-center gap-4">
                <p class="font-body text-body-md text-light-on-surface-variant">You have not placed any orders yet.</p>
                <a href="{{ route('catalog') }}" class="bg-light-primary text-light-on-primary px-6 py-3 font-label text-label-sm uppercase">
                    Browse Catalog
                </a>
            </div>
        @else
            <div class="border border-light-outline-variant bg-light-surface-bright overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-label-sm uppercase text-light-on-surface-variant">
                            <th class="px-5 py-3.5">Order Code</th>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5">Items</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Payment</th>
                            <th class="px-5 py-3.5 text-right">Total</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant text-sm">
                        @foreach ($orders as $order)
                            <tr>
                                <td class="px-5 py-4 font-mono">{{ $order->order_code }}</td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $order->order_date->format('d M Y, H:i') }}</td>
                                <td class="px-5 py-4 font-mono">{{ $order->items_count }}</td>
                                <td class="px-5 py-4 font-mono uppercase">{{ $order->status }}</td>
                                <td class="px-5 py-4 font-mono uppercase">{{ str_replace('_', ' ', $order->payment_status) }}</td>
                                <td class="px-5 py-4 font-mono text-right">${{ number_format((float) $order->total_amount, 2) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('orders.show', $order) }}" class="font-label text-label-sm uppercase underline">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>{{ $orders->links() }}</div>
        @endif
    </section>
@endsection
