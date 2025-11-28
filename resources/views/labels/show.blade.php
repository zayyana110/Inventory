@extends('layouts.app')

@section('title', 'Label - ' . ($product->name ?? 'Product'))

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-xl font-bold">Label Produk</h2>
            <div class="text-sm text-gray-600">{{ $product->name }}</div>
        </div>
        <div>
            <button onclick="window.print()" class="bg-blue-600 text-white px-3 py-1 rounded">Print</button>
        </div>
    </div>

    <div class="flex gap-8 items-center">
        <div>
            <svg id="barcode"></svg>
            <div class="text-sm mt-2">SKU: {{ $product->sku }}</div>
        </div>

        <div>
            <div id="qrcode"></div>
            <div class="text-sm mt-2">Scan QR untuk detail</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        try {
            JsBarcode('#barcode', '{{ $product->sku }}', {format: 'CODE128', displayValue: true, fontSize: 14});
        } catch (e) {
            console.warn('Barcode generation failed', e);
        }

        try {
            new QRCode(document.getElementById('qrcode'), {
                text: '{{ route("products.show", $product->id) }}',
                width: 128,
                height: 128
            });
        } catch (e) {
            console.warn('QR generation failed', e);
        }
    });
</script>

@endsection
