@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold">📦 Products</h2>
    <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Add Product
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if ($products->count() > 0)
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">SKU</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Category</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Price</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Stock</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono text-sm">{{ $product->sku }}</td>
                        <td class="px-6 py-4">{{ $product->name }}</td>
                        <td class="px-6 py-4">{{ $product->category->name }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">{{ $product->quantity }}</td>
                        <td class="px-6 py-4">
                            @if ($product->quantity == 0)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Out of Stock</span>
                            @elseif ($product->quantity < $product->minimum_stock)
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Low Stock</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">In Stock</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('products.show', $product) }}" class="text-green-600 hover:text-green-800">View</a>
                            <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="px-6 py-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="p-6 text-center text-gray-500">
            No products found. <a href="{{ route('products.create') }}" class="text-blue-600 hover:text-blue-800">Create one</a>
        </div>
    @endif
</div>
@endsection
