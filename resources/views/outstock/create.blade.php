@extends('layouts.app')

@section('title', 'Catat Barang Keluar')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">Catat Barang Keluar</h2>

    <form action="{{ route('outstock.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow">
        @csrf

        <div class="mb-4">
            <label for="product_id" class="block text-sm font-semibold mb-2">Produk *</label>
            <select name="product_id" id="product_id" class="w-full border rounded px-3 py-2 @error('product_id') border-red-500 @enderror" required>
                <option value="">Pilih produk</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} (stok: {{ $product->quantity }})</option>
                @endforeach
            </select>
            @error('product_id')
                <span class="text-red-600 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="quantity" class="block text-sm font-semibold mb-2">Jumlah *</label>
            <input type="number" name="quantity" id="quantity" class="w-full border rounded px-3 py-2 @error('quantity') border-red-500 @enderror" value="{{ old('quantity', 1) }}" required>
            @error('quantity')
                <span class="text-red-600 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="reference" class="block text-sm font-semibold mb-2">Referensi</label>
            <input type="text" name="reference" id="reference" class="w-full border rounded px-3 py-2" value="{{ old('reference') }}">
        </div>

        <div class="mb-4">
            <label for="notes" class="block text-sm font-semibold mb-2">Catatan</label>
            <textarea name="notes" id="notes" rows="3" class="w-full border rounded px-3 py-2">{{ old('notes') }}</textarea>
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Catat Keluar</button>
            <a href="{{ route('dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection
