@extends('layouts.app')

@section('title', 'Print Labels')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h2 class="text-xl font-bold">Print Labels</h2>
    <button onclick="window.print()" class="bg-blue-600 text-white px-3 py-1 rounded">Print All</button>
</div>

<div class="grid grid-cols-2 gap-6">
    @foreach($products as $product)
    <div class="p-4 bg-white rounded shadow">
        <div class="font-semibold">{{ $product->name }}</div>
        <div class="text-sm">SKU: {{ $product->sku }}</div>
        <svg id="barcode-{{ $product->id }}"></svg>
        <div id="qrcode-{{ $product->id }}" class="mt-2"></div>
    </div>
    @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @foreach($products as $product)
            try {
                JsBarcode('#barcode-{{ $product->id }}', '{{ $product->sku }}', {format: 'CODE128', displayValue: true, fontSize: 12});
            } catch (e) { }

            try {
                new QRCode(document.getElementById('qrcode-{{ $product->id }}'), {
                    text: '{{ route("products.show", $product->id) }}',
                    width: 96,
                    height: 96
                });
            } catch (e) { }
        @endforeach
    });
</script>

@endsection
