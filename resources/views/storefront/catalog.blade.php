@extends('layouts.app')

@section('title', 'Catalog — ATELIER VÉRON')

@section('content')
    <section class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16 flex flex-col gap-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-light-outline-variant pb-6">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Archive &amp; Season</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
                    Full Catalog
                </h1>
            </div>

            <form action="{{ route('catalog') }}" method="GET" class="flex flex-wrap items-center gap-3">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search designer or piece..." class="border border-light-outline-variant bg-light-surface-bright px-3 py-2 text-sm text-light-on-surface focus:border-light-on-surface focus:ring-0">
                <select name="sort" onchange="this.form.submit()" class="border border-light-outline-variant bg-light-surface-bright px-3 py-2 text-sm text-light-on-surface focus:border-light-on-surface focus:ring-0">
                    <option value="latest" @selected($sort === 'latest')>Newest First</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                </select>
                <button type="submit" class="bg-light-primary text-light-on-primary px-5 py-2 font-label text-label-sm uppercase">
                    Filter
                </button>
            </form>
        </div>

        <!-- Category Filter Strip -->
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('catalog', array_filter(['q' => request('q'), 'sort' => request('sort')])) }}"
               class="px-4 py-1.5 border font-label text-label-sm uppercase transition-colors {{ !request('category') ? 'bg-light-primary text-light-on-primary border-light-primary' : 'border-light-outline-variant text-light-on-surface-variant hover:border-light-on-surface' }}">
                All Pieces
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('catalog', array_filter(['category' => $category->slug, 'q' => request('q'), 'sort' => request('sort')])) }}"
                   class="px-4 py-1.5 border font-label text-label-sm uppercase transition-colors {{ request('category') === $category->slug ? 'bg-light-primary text-light-on-primary border-light-primary' : 'border-light-outline-variant text-light-on-surface-variant hover:border-light-on-surface' }}">
                    {{ $category->name }} ({{ $category->products_count }})
                </a>
            @endforeach
        </div>

        @if ($products->isEmpty())
            <div class="border border-light-outline-variant bg-light-surface-bright p-12 text-center flex flex-col items-center gap-4">
                <p class="font-body text-body-md text-light-on-surface-variant">No garments matched your current filter.</p>
                <a href="{{ route('catalog') }}" class="border border-light-on-surface px-6 py-2.5 font-label text-label-sm uppercase hover:bg-light-primary hover:text-light-on-primary transition-colors">
                    Reset Filters
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="pt-6 border-t border-light-outline-variant">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
