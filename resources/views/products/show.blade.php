@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold">{{ $product->name }}</h2>
        <div class="space-x-2">
            <a href="{{ route('products.edit', $product) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit</a>
            <a href="{{ route('products.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold mb-4">Product Information</h3>
            <div class="space-y-3">
                <div>
                    <span class="text-gray-600">SKU:</span>
                    <span class="font-mono font-bold">{{ $product->sku }}</span>
                </div>
                <div>
                    <span class="text-gray-600">Category:</span>
                    <span>{{ $product->category->name }}</span>
                </div>
                <div>
                    <span class="text-gray-600">Price:</span>
                    <span class="text-lg font-bold text-green-600">Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-gray-600">Description:</span>
                    <p>{{ $product->description ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold mb-4">Stock Information</h3>
            <div class="space-y-3">
                <div>
                    <span class="text-gray-600">Current Stock:</span>
                    <span class="text-2xl font-bold">{{ $product->quantity }}</span>
                </div>
                <div>
                    <span class="text-gray-600">Minimum Stock Level:</span>
                    <span>{{ $product->minimum_stock }}</span>
                </div>
                <div>
                    <span class="text-gray-600">Status:</span>
                    @if ($product->quantity == 0)
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded">Out of Stock</span>
                    @elseif ($product->quantity < $product->minimum_stock)
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded">Low Stock</span>
                    @else
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded">In Stock</span>
                    @endif
                </div>
                <div>
                    <span class="text-gray-600">Total Value:</span>
                    <span class="text-lg font-bold">Rp {{ number_format(($product->price * $product->quantity) ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    @if ($product->stockMovements->count() > 0)
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold mb-4">📊 Stock Movement History</h3>
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Date</th>
                        <th class="px-4 py-2 text-left">Type</th>
                        <th class="px-4 py-2 text-left">Quantity</th>
                        <th class="px-4 py-2 text-left">Reference</th>
                        <th class="px-4 py-2 text-left">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($product->stockMovements->sortByDesc('created_at') as $movement)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $movement->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-xs {{ $movement->type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($movement->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">{{ $movement->quantity }}</td>
                            <td class="px-4 py-2">{{ $movement->reference ?? '-' }}</td>
                            <td class="px-4 py-2">{{ Str::limit($movement->notes ?? '-', 30) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
