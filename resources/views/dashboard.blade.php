@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-semibold">Total Products</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $totalProducts }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-semibold">Total Categories</h3>
        <p class="text-3xl font-bold text-green-600">{{ $totalCategories }}</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-semibold">Low Stock Items</h3>
        <p class="text-3xl font-bold text-red-600">{{ $lowStockProducts->count() }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">⚠️ Low Stock Products</h2>
        @if ($lowStockProducts->count() > 0)
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Product</th>
                        <th class="px-4 py-2 text-left">Stock</th>
                        <th class="px-4 py-2 text-left">Min Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lowStockProducts as $product)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $product->name }}</td>
                            <td class="px-4 py-2">{{ $product->quantity }}</td>
                            <td class="px-4 py-2">{{ $product->minimum_stock }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">All products have sufficient stock!</p>
        @endif
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">📊 Quick Stats</h2>
        <div class="space-y-3">
            <div class="flex justify-between">
                <span>Average Product Price:</span>
                <span class="font-bold">Rp {{ number_format(\App\Models\Product::avg('price') ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Total Products Value:</span>
                <span class="font-bold">Rp {{ number_format(\App\Models\Product::sum(\DB::raw('price * quantity')) ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Out of Stock Products:</span>
                <span class="font-bold">{{ \App\Models\Product::where('quantity', 0)->count() }}</span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow mt-8">
    <h2 class="text-xl font-bold mb-4">📈 Recent Activities</h2>
    <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800">View all products →</a>
    <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-800 ml-4">View all categories →</a>
</div>
@endsection
