@php
    $sizes = $product->sizeList();
    $imageUrl = $product->imageUrl();
@endphp
<article
    data-category="{{ $product->category?->slug ?? 'all' }}"
    data-search="{{ strtolower($product->brand.' '.$product->name.' '.($product->category?->name ?? '')) }}"
    class="product-card group flex flex-col gap-3.5 h-full"
>
    <div class="relative aspect-[3/4] bg-light-surface-container border border-light-outline-variant overflow-hidden">
        <a href="{{ route('products.show', $product) }}" class="block w-full h-full">
            @if ($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $product->brand }} {{ $product->name }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
            @else
                <div class="w-full h-full flex items-center justify-center text-light-on-surface-variant font-mono text-xs uppercase">
                    No Image
                </div>
            @endif
        </a>

        @if ($product->stock < 1)
            <span class="absolute top-3 left-3 bg-light-primary text-light-on-primary font-mono text-[10px] uppercase px-2.5 py-1 tracking-wider">
                Sold Out
            </span>
        @endif

        @if ($product->stock > 0)
            <footer class="size-drawer absolute inset-x-0 bottom-0 bg-light-surface-bright/95 border-t border-light-outline-variant px-3 py-2.5 flex items-center justify-between gap-2 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-150">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Quick Add</span>
                <div class="flex flex-wrap items-center gap-1">
                    @foreach ($sizes as $size)
                        <form action="{{ route('cart.add') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="size" value="{{ $size }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="px-2 py-0.5 font-mono text-mono-sm text-light-on-surface border border-light-outline-variant hover:bg-light-primary hover:text-light-on-primary hover:border-light-primary transition-colors">
                                {{ $size }}
                            </button>
                        </form>
                    @endforeach
                </div>
            </footer>
        @endif
    </div>

    <header class="flex flex-col gap-1">
        <div class="flex items-baseline justify-between gap-2">
            <h3 class="font-title text-title-sm text-light-on-surface">
                <a href="{{ route('products.show', $product) }}" class="hover:underline">{{ $product->brand }}</a>
            </h3>
            <span class="font-mono text-mono-sm tabular-nums text-light-on-surface">
                ${{ number_format((float) $product->price, 0) }}
            </span>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </p>
    </header>
</article>
