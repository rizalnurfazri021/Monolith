@extends('layouts.admin')

@section('title', 'Products — Admin | ATELIER VÉRON')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-light-outline-variant pb-5">
            <div>
                <span class="font-label text-xs uppercase tracking-widest text-light-on-surface-variant">Inventory</span>
                <h1 class="font-headline text-3xl text-light-on-surface mt-1">Products</h1>
            </div>

            <div class="flex items-center gap-3">
                <form action="{{ route('admin.products.index') }}" method="GET" class="flex items-center gap-2">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search brand or piece..." class="border border-light-outline-variant bg-light-surface-bright px-3 py-2 text-sm">
                    <button type="submit" class="border border-light-outline-variant px-4 py-2 font-label text-xs uppercase">Search</button>
                </form>
                <a href="{{ route('admin.products.create') }}" class="bg-light-primary text-light-on-primary px-5 py-2.5 font-label text-xs uppercase tracking-wider">
                    + New Product
                </a>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="border border-light-outline-variant bg-light-surface-bright p-10 text-center text-sm text-light-on-surface-variant">
                No products found.
            </div>
        @else
            <div class="border border-light-outline-variant bg-light-surface-bright overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-xs uppercase text-light-on-surface-variant">
                            <th class="px-5 py-3.5">Piece</th>
                            <th class="px-5 py-3.5">Category</th>
                            <th class="px-5 py-3.5">Price</th>
                            <th class="px-5 py-3.5">Stock</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($products as $product)
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($product->imageUrl())
                                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-10 h-12 object-cover border border-light-outline-variant">
                                        @endif
                                        <div>
                                            <div class="font-medium">{{ $product->brand }}</div>
                                            <div class="text-xs text-light-on-surface-variant">{{ $product->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-light-on-surface-variant">{{ $product->category?->name }}</td>
                                <td class="px-5 py-4 font-mono">${{ number_format((float) $product->price, 2) }}</td>
                                <td class="px-5 py-4 font-mono">{{ $product->stock }}</td>
                                <td class="px-5 py-4 text-right space-x-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="font-label text-xs uppercase underline">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-xs uppercase text-[#BA1A1A] underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>{{ $products->links() }}</div>
        @endif
    </div>
@endsection
