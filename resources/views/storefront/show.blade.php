@extends('layouts.app')

@section('title', $product->brand.' — '.$product->name.' | ATELIER VÉRON')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16">
        <nav aria-label="Breadcrumb" class="mb-8 flex items-center gap-2 font-label text-label-sm uppercase text-light-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-light-on-surface">Home</a>
            <span>/</span>
            <a href="{{ route('catalog', ['category' => $product->category?->slug]) }}" class="hover:text-light-on-surface">{{ $product->category?->name ?? 'Catalog' }}</a>
            <span>/</span>
            <span class="text-light-on-surface">{{ $product->brand }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-6 aspect-[3/4] bg-light-surface-container border border-light-outline-variant overflow-hidden">
                @if ($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->brand }} {{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center font-mono text-xs uppercase text-light-on-surface-variant">
                        No Image Available
                    </div>
                @endif
            </div>

            <div class="lg:col-span-6 flex flex-col gap-8 lg:sticky lg:top-28">
                <div class="flex flex-col gap-3 border-b border-light-outline-variant pb-6">
                    <span class="font-label text-label-sm uppercase text-light-on-surface-variant">
                        {{ $product->category?->name }}
                    </span>
                    <h1 class="font-headline text-headline-lg text-light-on-surface">{{ $product->brand }}</h1>
                    <p class="font-title text-title-md text-light-on-surface-variant">{{ $product->name }}</p>
                    <div class="pt-2 flex items-center justify-between">
                        <span class="font-mono text-2xl tabular-nums text-light-on-surface">
                            ${{ number_format((float) $product->price, 2) }}
                        </span>
                        <span class="font-mono text-mono-sm uppercase px-3 py-1 border {{ $product->stock > 0 ? 'border-light-outline-variant text-light-on-surface' : 'border-[#BA1A1A] text-[#93000A]' }}">
                            {{ $product->stock > 0 ? $product->stock.' IN STOCK' : 'OUT OF STOCK' }}
                        </span>
                    </div>
                </div>

                @if ($product->description)
                    <p class="font-body text-body-md text-light-on-surface-variant leading-relaxed">
                        {{ $product->description }}
                    </p>
                @endif

                @if ($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex flex-col gap-6">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="flex flex-col gap-2">
                            <label class="font-label text-label-sm uppercase text-light-on-surface">Select Size</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($product->sizeList() as $index => $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="size" value="{{ $size }}" class="peer sr-only" @checked($index === 0)>
                                        <span class="inline-block px-4 py-2 border border-light-outline-variant font-mono text-mono-sm text-light-on-surface peer-checked:bg-light-primary peer-checked:text-light-on-primary peer-checked:border-light-primary transition-colors">
                                            {{ $size }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 max-w-[140px]">
                            <label for="quantity" class="font-label text-label-sm uppercase text-light-on-surface">Quantity</label>
                            <input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1" class="border border-light-outline-variant bg-light-surface-bright px-3 py-2 font-mono text-sm text-light-on-surface focus:border-light-on-surface focus:ring-0">
                        </div>

                        <button type="submit" class="w-full bg-light-primary text-light-on-primary py-4 font-label text-label-lg uppercase hover:bg-light-primary-container transition-colors">
                            Add to Shopping Bag
                        </button>
                    </form>
                @else
                    <div class="border border-light-outline-variant bg-light-surface-container-low p-4 text-center">
                        <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Currently Unavailable</span>
                    </div>
                @endif
            </div>
        </div>

        @if ($relatedProducts->isNotEmpty())
            <div class="mt-20 pt-12 border-t border-light-outline-variant flex flex-col gap-8">
                <h2 class="font-headline text-headline-md text-light-on-surface">Related Pieces</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
                    @foreach ($relatedProducts as $related)
                        @include('partials.product-card', ['product' => $related])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
