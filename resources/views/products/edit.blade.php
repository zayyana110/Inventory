@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">Edit Product</h2>

    <form action="{{ route('products.update', $product) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-semibold mb-2">Product Name *</label>
                <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="sku" class="block text-sm font-semibold mb-2">SKU *</label>
                <input type="text" name="sku" id="sku" class="w-full border rounded px-3 py-2 @error('sku') border-red-500 @enderror" value="{{ old('sku', $product->sku) }}" required>
                @error('sku')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold mb-2">Category *</label>
                <select name="category_id" id="category_id" class="w-full border rounded px-3 py-2 @error('category_id') border-red-500 @enderror" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-sm font-semibold mb-2">Price *</label>
                <input type="number" name="price" id="price" step="0.01" class="w-full border rounded px-3 py-2 @error('price') border-red-500 @enderror" value="{{ old('price', $product->price) }}" required>
                @error('price')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="quantity" class="block text-sm font-semibold mb-2">Quantity *</label>
                <input type="number" name="quantity" id="quantity" class="w-full border rounded px-3 py-2 @error('quantity') border-red-500 @enderror" value="{{ old('quantity', $product->quantity) }}" required>
                @error('quantity')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="minimum_stock" class="block text-sm font-semibold mb-2">Minimum Stock *</label>
                <input type="number" name="minimum_stock" id="minimum_stock" class="w-full border rounded px-3 py-2 @error('minimum_stock') border-red-500 @enderror" value="{{ old('minimum_stock', $product->minimum_stock) }}" required>
                @error('minimum_stock')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="mt-4">
            <label for="description" class="block text-sm font-semibold mb-2">Description</label>
            <textarea name="description" id="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex space-x-4 mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Product</button>
            <a href="{{ route('products.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Cancel</a>
        </div>
    </form>
</div>
@endsection
