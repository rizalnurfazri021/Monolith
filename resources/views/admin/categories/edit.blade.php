@extends('layouts.admin')

@section('title', 'Edit Category — Admin | ATELIER VÉRON')

@section('content')
    <div class="max-w-xl flex flex-col gap-8">
        <div class="border-b border-light-outline-variant pb-4 flex items-center justify-between">
            <h1 class="font-headline text-3xl">Edit Category</h1>
            <a href="{{ route('admin.categories.index') }}" class="font-label text-xs uppercase underline">Back</a>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="border border-light-outline-variant bg-light-surface-bright p-6 flex flex-col gap-5">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-label text-xs uppercase">Category Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required class="border border-light-outline-variant px-3 py-2 text-sm">
                @error('name')
                    <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="description" class="font-label text-xs uppercase">Description</label>
                <textarea id="description" name="description" rows="3" class="border border-light-outline-variant px-3 py-2 text-sm">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-[#BA1A1A]">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="bg-light-primary text-light-on-primary py-3 font-label text-xs uppercase tracking-wider">
                Update Category
            </button>
        </form>
    </div>
@endsection
