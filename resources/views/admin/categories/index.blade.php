@extends('layouts.admin')

@section('title', 'Categories — Admin | ATELIER VÉRON')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex items-end justify-between border-b border-light-outline-variant pb-5">
            <div>
                <span class="font-label text-xs uppercase tracking-widest text-light-on-surface-variant">Catalog Structure</span>
                <h1 class="font-headline text-3xl text-light-on-surface mt-1">Categories</h1>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="bg-light-primary text-light-on-primary px-5 py-2.5 font-label text-xs uppercase tracking-wider">
                + New Category
            </a>
        </div>

        @if ($categories->isEmpty())
            <div class="border border-light-outline-variant bg-light-surface-bright p-10 text-center text-sm text-light-on-surface-variant">
                No categories found.
            </div>
        @else
            <div class="border border-light-outline-variant bg-light-surface-bright overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-xs uppercase text-light-on-surface-variant">
                            <th class="px-5 py-3.5">Name</th>
                            <th class="px-5 py-3.5">Slug</th>
                            <th class="px-5 py-3.5">Products</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($categories as $category)
                            <tr>
                                <td class="px-5 py-4 font-medium">{{ $category->name }}</td>
                                <td class="px-5 py-4 font-mono text-xs text-light-on-surface-variant">{{ $category->slug }}</td>
                                <td class="px-5 py-4 font-mono">{{ $category->products_count }}</td>
                                <td class="px-5 py-4 text-right space-x-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="font-label text-xs uppercase underline">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category?');">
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
            <div>{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
