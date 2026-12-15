@extends('layouts.admin')

@section('title', 'Admin Dashboard — ATELIER VÉRON')

@section('content')
    <div class="flex flex-col gap-10">
        <div class="border-b border-light-outline-variant pb-5">
            <span class="font-label text-xs uppercase tracking-widest text-light-on-surface-variant">Operations Overview</span>
            <h1 class="font-headline text-3xl text-light-on-surface mt-1">Dashboard</h1>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="border border-light-outline-variant bg-light-surface-bright p-6">
                <div class="font-label text-xs uppercase tracking-wider text-light-on-surface-variant">Total Products</div>
                <div class="font-mono text-3xl mt-2">{{ $totalProducts }}</div>
            </div>
            <div class="border border-light-outline-variant bg-light-surface-bright p-6">
                <div class="font-label text-xs uppercase tracking-wider text-light-on-surface-variant">Total Categories</div>
                <div class="font-mono text-3xl mt-2">{{ $totalCategories }}</div>
            </div>
            <div class="border border-light-outline-variant bg-light-surface-bright p-6">
                <div class="font-label text-xs uppercase tracking-wider text-light-on-surface-variant">Total Orders</div>
                <div class="font-mono text-3xl mt-2">{{ $totalOrders }}</div>
            </div>
            <div class="border border-light-outline-variant bg-light-surface-bright p-6">
                <div class="font-label text-xs uppercase tracking-wider text-light-on-surface-variant">Pending Orders</div>
                <div class="font-mono text-3xl mt-2">{{ $pendingOrders }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                    <h2 class="font-headline text-xl">Recent Orders</h2>
                    <a href="{{ route('admin.orders.index') }}" class="font-label text-xs uppercase underline">View All</a>
                </div>
                @if ($recentOrders->isEmpty())
                    <p class="text-sm text-light-on-surface-variant">No orders placed yet.</p>
                @else
                    <div class="divide-y divide-light-outline-variant text-sm">
                        @foreach ($recentOrders as $order)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-mono underline">{{ $order->order_code }}</a>
                                    <div class="text-xs text-light-on-surface-variant">{{ $order->user?->name ?? $order->shipping_name }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-mono">${{ number_format((float) $order->total_amount, 2) }}</div>
                                    <div class="font-mono text-xs uppercase text-light-on-surface-variant">{{ $order->status }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-3">
                    <h2 class="font-headline text-xl">Low Stock Pieces (≤ 5)</h2>
                    <a href="{{ route('admin.products.index') }}" class="font-label text-xs uppercase underline">Manage Products</a>
                </div>
                @if ($lowStockProducts->isEmpty())
                    <p class="text-sm text-light-on-surface-variant">All products have healthy stock levels.</p>
                @else
                    <div class="divide-y divide-light-outline-variant text-sm">
                        @foreach ($lowStockProducts as $product)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-medium underline">{{ $product->brand }} — {{ $product->name }}</a>
                                    <div class="text-xs text-light-on-surface-variant">{{ $product->category?->name }}</div>
                                </div>
                                <span class="font-mono text-xs px-2.5 py-1 border border-light-outline-variant">{{ $product->stock }} left</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
