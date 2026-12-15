@extends('layouts.app')

@section('title', 'ATELIER VÉRON — Luxury Fashion & Editorial Streetwear')

@section('content')
    <!-- Full-Width Editorial Hero Banner -->
    <section aria-label="Featured Collection" class="relative w-full border-b border-light-outline-variant bg-light-surface-container overflow-hidden">
        <div class="relative w-full h-[520px] lg:h-[620px]">
            <img src="{{ asset('images/hero-atelier.jpg') }}" alt="High-fashion luxury streetwear editorial showcasing oversized charcoal wool overcoat" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-light-primary/80 via-light-primary/35 to-transparent"></div>

            <div class="absolute inset-0 max-w-[1440px] mx-auto px-6 lg:px-12 flex flex-col justify-end pb-14 lg:pb-20">
                <div class="max-w-xl flex flex-col gap-5">
                    <span class="font-label text-label-sm uppercase text-light-on-primary/90 tracking-widest">
                        Autumn / Winter 2026 — Editorial Issue 04
                    </span>
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary">
                        Architectural Streetwear &amp; Tailored Form
                    </h1>
                    <p class="font-body text-body-md text-light-on-primary/90 max-w-md">
                        A curated study in heavyweight virgin wool, Japanese technical nylon, and monochrome proportions from Paris, Milan, and Tokyo.
                    </p>
                    <div class="pt-2 flex items-center gap-4">
                        <a href="#new-arrivals" class="inline-flex items-center justify-center bg-light-surface-bright text-light-on-surface px-7 py-3.5 border border-light-surface-bright hover:bg-light-surface-container transition-colors">
                            <span class="font-label text-label-lg uppercase">Shop New Arrivals</span>
                        </a>
                        <a href="{{ route('catalog') }}" class="inline-flex items-center justify-center border border-light-on-primary/70 text-light-on-primary px-7 py-3.5 hover:bg-light-on-primary hover:text-light-primary transition-colors">
                            <span class="font-label text-label-lg uppercase">Browse Catalog</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Curated Product Grid -->
    <section id="new-arrivals" class="max-w-[1440px] mx-auto px-6 lg:px-12 py-16 lg:py-24 flex flex-col gap-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-light-outline-variant pb-6">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">Curated Selection</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
                    New Arrivals
                </h2>
            </div>

            <div class="flex flex-wrap items-center justify-between md:justify-end gap-6">
                <div role="tablist" aria-label="Product categories" class="flex flex-wrap items-center gap-6">
                    <button type="button" role="tab" aria-selected="true" data-filter="all" class="filter-tab font-label text-label-lg uppercase text-light-on-surface border-b border-light-on-surface pb-1 transition-colors">
                        All
                    </button>
                    @foreach ($categories as $category)
                        <button type="button" role="tab" aria-selected="false" data-filter="{{ $category->slug }}" class="filter-tab font-label text-label-lg uppercase text-light-on-surface-variant hover:text-light-on-surface pb-1 transition-colors">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
                <span id="visible-count" class="font-mono text-mono-sm tabular-nums text-light-on-surface-variant">
                    {{ str_pad((string) $products->count(), 2, '0', STR_PAD_LEFT) }} PIECES
                </span>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="border border-light-outline-variant bg-light-surface-bright p-12 text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">No pieces are currently available in the catalog.</p>
            </div>
        @else
            <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12 items-stretch">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif

        <div class="pt-4 flex justify-center">
            <a href="{{ route('catalog') }}" class="inline-flex items-center justify-center bg-light-surface text-light-on-surface px-10 py-3.5 border border-light-outline-variant hover:border-light-on-surface transition-colors">
                <span class="font-label text-label-lg uppercase">View Full Archive ({{ $totalProductsCount }})</span>
            </a>
        </div>
    </section>

    <!-- Minimalist Editorial Brand Index Strip -->
    <section id="brands" class="border-t border-light-outline-variant bg-light-surface-container-low">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 flex flex-col gap-3">
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant">House Roster</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
                    Curated Designers
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                    Direct seasonal allocations from independent ateliers and heritage fashion houses.
                </p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach (['Maison Margiela', 'Lemaire', 'Our Legacy', 'Rick Owens'] as $brandName)
                    <a href="{{ route('catalog', ['q' => $brandName]) }}" class="bg-light-surface border border-light-outline-variant px-4 py-5 text-center hover:border-light-on-surface transition-colors">
                        <span class="font-title text-title-sm text-light-on-surface">{{ $brandName }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        var cards = Array.prototype.slice.call(document.querySelectorAll('.product-card'));
        var filterTabs = Array.prototype.slice.call(document.querySelectorAll('.filter-tab'));
        var visibleCountLabel = document.getElementById('visible-count');

        filterTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var activeFilter = tab.getAttribute('data-filter') || 'all';
                filterTabs.forEach(function (t) {
                    var isActive = t === tab;
                    t.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    if (isActive) {
                        t.classList.add('text-light-on-surface', 'border-b', 'border-light-on-surface');
                        t.classList.remove('text-light-on-surface-variant');
                    } else {
                        t.classList.remove('text-light-on-surface', 'border-b', 'border-light-on-surface');
                        t.classList.add('text-light-on-surface-variant');
                    }
                });

                var visible = 0;
                cards.forEach(function (card) {
                    var cat = card.getAttribute('data-category') || '';
                    if (activeFilter === 'all' || cat === activeFilter) {
                        card.classList.remove('hidden');
                        visible += 1;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                if (visibleCountLabel) {
                    visibleCountLabel.textContent = (visible < 10 ? '0' + visible : String(visible)) + ' PIECES';
                }
            });
        });
    })();
</script>
@endpush
