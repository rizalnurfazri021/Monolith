@extends('layouts.admin')

@section('title', 'Edit Product — Admin | ATELIER VÉRON')

@section('content')
    <div class="max-w-2xl flex flex-col gap-8">
        <div class="border-b border-light-outline-variant pb-4 flex items-center justify-between">
            <h1 class="font-headline text-3xl">Edit Product</h1>
            <a href="{{ route('admin.products.index') }}" class="font-label text-xs uppercase underline">Back</a>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="category_id" class="font-label text-xs uppercase">Category</label>
                    <select id="category_id" name="category_id" required class="border border-light-outline-variant px-3 py-2 text-sm">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="brand" class="font-label text-xs uppercase">Brand / House</label>
                    <input id="brand" name="brand" type="text" value="{{ old('brand', $product->brand) }}" required class="border border-light-outline-variant px-3 py-2 text-sm">
                    @error('brand') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-label text-xs uppercase">Product Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required class="border border-light-outline-variant px-3 py-2 text-sm">
                @error('name') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="description" class="font-label text-xs uppercase">Description</label>
                <textarea id="description" name="description" rows="3" class="border border-light-outline-variant px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
                @error('description') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="price" class="font-label text-xs uppercase">Price ($)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}" required class="border border-light-outline-variant px-3 py-2 text-sm font-mono">
                    @error('price') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="stock" class="font-label text-xs uppercase">Stock</label>
                    <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" required class="border border-light-outline-variant px-3 py-2 text-sm font-mono">
                    @error('stock') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="sizes" class="font-label text-xs uppercase">Sizes</label>
                    <input id="sizes" name="sizes" type="text" value="{{ old('sizes', $product->sizes) }}" class="border border-light-outline-variant px-3 py-2 text-sm font-mono">
                    @error('sizes') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="image_file" class="font-label text-xs uppercase">Replace Image File</label>
                    <input id="image_file" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp" class="text-sm">
                    @error('image_file') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="image_url" class="font-label text-xs uppercase">Or Image URL</label>
                    <input id="image_url" name="image_url" type="url" value="{{ old('image_url', filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : '') }}" class="border border-light-outline-variant px-3 py-2 text-sm">
                    @error('image_url') <span class="text-xs text-[#BA1A1A]">{{ $message }}</span> @enderror
                </div>
            </div>

            <button type="submit" class="bg-light-primary text-light-on-primary py-3 font-label text-xs uppercase tracking-wider">
                Update Product
            </button>
        </form>
    </div>
@endsection
