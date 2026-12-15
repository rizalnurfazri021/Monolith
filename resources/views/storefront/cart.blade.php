@extends('layouts.app')

@section('title', 'Shopping Bag — ATELIER VÉRON')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16 flex flex-col gap-10">
        <div class="border-b border-light-outline-variant pb-6 flex items-end justify-between">
            <div>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Your Selection</span>
                <h1 class="font-headline text-headline-lg text-light-on-surface">Shopping Bag</h1>
            </div>
            <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $totalCount }} ITEM(S)</span>
        </div>

        @if ($items === [])
            <div class="border border-light-outline-variant bg-light-surface-bright p-12 text-center flex flex-col items-center gap-5">
                <p class="font-body text-body-md text-light-on-surface-variant">Your shopping bag is currently empty.</p>
                <a href="{{ route('catalog') }}" class="bg-light-primary text-light-on-primary px-8 py-3 font-label text-label-lg uppercase">
                    Explore Catalog
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-8 flex flex-col divide-y divide-light-outline-variant border border-light-outline-variant bg-light-surface-bright">
                    @foreach ($items as $item)
                        @php $product = $item['product']; @endphp
                        <div class="p-6 flex flex-col sm:flex-row gap-6 items-start sm:items-center justify-between">
                            <div class="flex items-center gap-5">
                                <a href="{{ route('products.show', $product) }}" class="w-20 h-28 bg-light-surface-container border border-light-outline-variant overflow-hidden shrink-0">
                                    @if ($product->imageUrl())
                                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @endif
                                </a>
                                <div class="flex flex-col gap-1">
                                    <span class="font-title text-title-sm text-light-on-surface">{{ $product->brand }}</span>
                                    <a href="{{ route('products.show', $product) }}" class="font-body text-body-sm text-light-on-surface-variant hover:underline">{{ $product->name }}</a>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant">SIZE: {{ $item['size'] }} · STOCK: {{ $product->stock }}</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface">${{ number_format($item['unit_price'], 2) }} each</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-6 self-end sm:self-center">
                                <form action="{{ route('cart.update', $item['key']) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $product->stock }}" aria-label="Quantity" class="w-16 border border-light-outline-variant px-2 py-1.5 font-mono text-sm text-center">
                                    <button type="submit" class="border border-light-outline-variant px-3 py-1.5 font-label text-label-sm uppercase hover:border-light-on-surface">
                                        Update
                                    </button>
                                </form>

                                <span class="font-mono text-sm tabular-nums text-light-on-surface min-w-[90px] text-right">
                                    ${{ number_format($item['subtotal'], 2) }}
                                </span>

                                <form action="{{ route('cart.remove', $item['key']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Remove item" class="text-light-on-surface-variant hover:text-[#BA1A1A] transition-colors">
                                        <span class="material-symbols-outlined text-[20px]">close</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="lg:col-span-4 border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-6">
                    <h2 class="font-headline text-headline-md text-light-on-surface border-b border-light-outline-variant pb-4">Order Summary</h2>
                    <div class="flex items-center justify-between font-body text-body-md">
                        <span class="text-light-on-surface-variant">Subtotal</span>
                        <span class="font-mono tabular-nums text-light-on-surface">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between font-title text-title-md border-t border-light-outline-variant pt-4">
                        <span>Total</span>
                        <span class="font-mono tabular-nums">${{ number_format($total, 2) }}</span>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}" class="w-full text-center bg-light-primary text-light-on-primary py-3.5 font-label text-label-lg uppercase hover:bg-light-primary-container transition-colors">
                            Proceed to Checkout
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center bg-light-primary text-light-on-primary py-3.5 font-label text-label-lg uppercase hover:bg-light-primary-container transition-colors">
                            Sign In to Checkout
                        </a>
                    @endauth
                </aside>
            </div>
        @endif
    </section>
@endsection
