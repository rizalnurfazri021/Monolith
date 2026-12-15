<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — ATELIER VÉRON')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'light-primary': '#020304',
                        'light-on-primary': '#FFFFFF',
                        'light-surface': '#FAF9F8',
                        'light-surface-bright': '#FFFFFF',
                        'light-surface-container-low': '#F5F5F7',
                        'light-surface-container': '#F0F0F4',
                        'light-on-surface': '#1C1B1B',
                        'light-on-surface-variant': '#45474A',
                        'light-outline-variant': '#C6C6CA',
                    },
                    fontFamily: {
                        'headline': ['"Crimson Pro"', 'serif'],
                        'body': ['"Lato"', 'sans-serif'],
                        'label': ['"Lato"', 'sans-serif'],
                        'mono': ['"Spline Sans Mono"', 'monospace'],
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;500;600&family=Lato:wght@300;400;600;700&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@200..400&display=block" rel="stylesheet">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-40 bg-light-primary text-light-on-primary border-b border-light-outline-variant">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-12 h-16 flex items-center justify-between gap-6">
                <div class="flex items-center gap-8">
                    <a href="{{ route('admin.dashboard') }}" class="font-headline text-xl tracking-tight">
                        ATELIER VÉRON <span class="font-mono text-[11px] uppercase tracking-widest opacity-70 ml-2">ADMIN</span>
                    </a>
                    <nav class="hidden md:flex items-center gap-6">
                        <a href="{{ route('admin.dashboard') }}" class="font-label text-xs uppercase tracking-wider {{ request()->routeIs('admin.dashboard') ? 'underline underline-offset-4' : 'opacity-75 hover:opacity-100' }}">Dashboard</a>
                        <a href="{{ route('admin.categories.index') }}" class="font-label text-xs uppercase tracking-wider {{ request()->routeIs('admin.categories.*') ? 'underline underline-offset-4' : 'opacity-75 hover:opacity-100' }}">Categories</a>
                        <a href="{{ route('admin.products.index') }}" class="font-label text-xs uppercase tracking-wider {{ request()->routeIs('admin.products.*') ? 'underline underline-offset-4' : 'opacity-75 hover:opacity-100' }}">Products</a>
                        <a href="{{ route('admin.orders.index') }}" class="font-label text-xs uppercase tracking-wider {{ request()->routeIs('admin.orders.*') ? 'underline underline-offset-4' : 'opacity-75 hover:opacity-100' }}">Orders</a>
                    </nav>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="font-label text-xs uppercase tracking-wider opacity-80 hover:opacity-100">Storefront</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="font-label text-xs uppercase tracking-wider border border-white/30 px-3 py-1.5 hover:bg-white hover:text-light-primary transition-colors">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-[1440px] w-full mx-auto px-6 lg:px-12 py-10">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</body>
</html>
