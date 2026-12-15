<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ATELIER VÉRON — Luxury Fashion & Editorial Streetwear')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'light-primary': '#020304',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#1C1D1F',
                        'light-on-primary-container': '#F0F0F4',
                        'light-secondary': '#5F5E5F',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#E2DFE0',
                        'light-on-secondary-container': '#1C1B1B',
                        'light-tertiary': '#45474A',
                        'light-on-tertiary': '#FFFFFF',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#FAF9F8',
                        'light-on-background': '#1C1B1B',
                        'light-surface': '#FAF9F8',
                        'light-surface-dim': '#DDD9D9',
                        'light-surface-bright': '#FFFFFF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F5F5F7',
                        'light-surface-container': '#F0F0F4',
                        'light-surface-container-high': '#E8E8EC',
                        'light-surface-container-highest': '#E2E2E6',
                        'light-on-surface': '#1C1B1B',
                        'light-surface-variant': '#E2E2E6',
                        'light-on-surface-variant': '#45474A',
                        'light-outline': '#76777B',
                        'light-outline-variant': '#C6C6CA',
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '2px',
                        'DEFAULT': '2px',
                        'md': '4px',
                        'lg': '8px',
                        'full': '9999px',
                    },
                    fontFamily: {
                        'display': ['"Crimson Pro"', 'serif'],
                        'headline': ['"Crimson Pro"', 'serif'],
                        'title': ['"Lato"', 'sans-serif'],
                        'body': ['"Lato"', 'sans-serif'],
                        'label': ['"Lato"', 'sans-serif'],
                        'mono': ['"Spline Sans Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['56px', { lineHeight: '62px', letterSpacing: '-0.5px', fontWeight: '400' }],
                        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '400' }],
                        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '400' }],
                        'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '400' }],
                        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '500' }],
                        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0.15px', fontWeight: '600' }],
                        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0.15px', fontWeight: '400' }],
                        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '400' }],
                        'label-lg': ['13px', { lineHeight: '18px', letterSpacing: '0.6px', fontWeight: '600' }],
                        'label-sm': ['11px', { lineHeight: '16px', letterSpacing: '0.8px', fontWeight: '600' }],
                        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '400' }],
                    },
                    transitionDuration: {
                        'state-change': '150ms',
                        'image-hover': '300ms',
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,400;0,500;0,600;1,400&family=Lato:wght@300;400;600;700&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@200..400,0..1&display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
            font-variation-settings: 'wght' 200, 'FILL' 0;
        }
    </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-primary selection:text-light-on-primary">
    @php
        $bagCount = collect(session('cart', []))->sum('quantity');
    @endphp
    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation Bar -->
        <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12 h-20 flex items-center justify-between gap-6">
                <div class="flex items-center gap-10">
                    <a href="{{ route('home') }}" class="font-headline text-headline-md tracking-tight text-light-on-surface whitespace-nowrap">
                        ATELIER VÉRON
                    </a>
                    <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-8">
                        <a href="{{ route('home') }}" class="font-label text-label-lg uppercase pb-0.5 transition-colors {{ request()->routeIs('home') ? 'text-light-on-surface border-b border-light-on-surface' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                            New Arrivals
                        </a>
                        <a href="{{ route('catalog') }}" class="font-label text-label-lg uppercase pb-0.5 transition-colors {{ request()->routeIs('catalog') || request()->routeIs('products.show') ? 'text-light-on-surface border-b border-light-on-surface' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                            Catalog
                        </a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="font-label text-label-lg uppercase pb-0.5 transition-colors {{ request()->routeIs('orders.*') ? 'text-light-on-surface border-b border-light-on-surface' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                                My Orders
                            </a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="font-label text-label-lg uppercase text-light-on-surface-variant hover:text-light-on-surface pb-0.5 transition-colors">
                                    Admin Panel
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <div class="flex items-center gap-4 lg:gap-6">
                    <form action="{{ route('catalog') }}" method="GET" role="search" class="hidden sm:flex items-center w-48 lg:w-64 border-b border-light-outline-variant focus-within:border-light-on-surface transition-colors py-1.5">
                        <input name="q" type="search" value="{{ request('q') }}" aria-label="Search designers or garments" placeholder="Search designers, pieces..." class="w-full bg-transparent border-0 p-0 font-body text-body-sm text-light-on-surface placeholder:text-light-outline focus:ring-0">
                        <button type="submit" aria-label="Submit search" class="text-light-on-surface-variant hover:text-light-on-surface transition-colors pl-2 flex items-center">
                            <span class="material-symbols-outlined text-[18px]">search</span>
                        </button>
                    </form>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('cart.index') }}" aria-label="Shopping bag" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full text-light-on-surface hover:bg-light-surface-container transition-colors">
                            <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                            @if ($bagCount > 0)
                                <span class="absolute top-1.5 right-1.5 w-4 h-4 rounded-full bg-light-primary text-light-on-primary font-mono text-[10px] flex items-center justify-center leading-none">
                                    {{ $bagCount }}
                                </span>
                            @endif
                        </a>

                        @auth
                            <div class="hidden sm:flex items-center gap-3 pl-2 border-l border-light-outline-variant">
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ auth()->user()->name }}</span>
                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="font-label text-label-sm uppercase text-light-on-surface hover:underline">
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" aria-label="Sign in" class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-light-outline-variant hover:border-light-on-surface font-label text-label-sm uppercase text-light-on-surface transition-colors">
                                <span class="material-symbols-outlined text-[16px]">person</span>
                                <span>Sign In</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1">
            @include('partials.alerts')
            @yield('content')
        </main>

        <footer class="border-t border-light-outline-variant bg-light-surface mt-auto">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="flex flex-col gap-1">
                    <span class="font-headline text-headline-md text-light-on-surface">ATELIER VÉRON</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Paris · Milan · Tokyo</span>
                </div>
                <div class="flex flex-wrap items-center gap-8">
                    <a href="{{ route('catalog') }}" class="font-label text-label-sm uppercase text-light-on-surface-variant hover:text-light-on-surface transition-colors">Catalog</a>
                    <a href="{{ route('cart.index') }}" class="font-label text-label-sm uppercase text-light-on-surface-variant hover:text-light-on-surface transition-colors">Shopping Bag</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="font-label text-label-sm uppercase text-light-on-surface-variant hover:text-light-on-surface transition-colors">Order History</a>
                    @else
                        <a href="{{ route('login') }}" class="font-label text-label-sm uppercase text-light-on-surface-variant hover:text-light-on-surface transition-colors">Client Login</a>
                    @endauth
                </div>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
