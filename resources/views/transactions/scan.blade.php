@extends('layouts.app')

@section('title', 'Scan Produk')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Scan Produk</h2>

    <div class="mb-4">
        <label class="block text-sm">Scanner input (gunakan barcode scanner atau masukkan SKU):</label>
        <input id="scannerInput" class="border p-2 w-full" placeholder="Scan or type SKU and press Enter" />
    </div>

    <div class="mb-4">
        <button id="openCamera" class="bg-green-600 text-white px-3 py-1 rounded">Buka Kamera (QR/Barcode)</button>
    </div>

    <div id="reader" style="width:100%;max-width:480px;display:none;margin-bottom:12px;"></div>

    <div id="result" class="mt-4"></div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/minified/html5-qrcode.min.js"></script>
<script>
    const input = document.getElementById('scannerInput');
    const resultEl = document.getElementById('result');
    const readerEl = document.getElementById('reader');
    const openCameraBtn = document.getElementById('openCamera');

    const currencyFormatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const code = input.value.trim();
            fetchProduct(code);
            input.value = '';
        }
    });

    openCameraBtn.addEventListener('click', async function () {
        if (readerEl.style.display === 'none') {
            readerEl.style.display = 'block';
            const html5QrCode = new Html5Qrcode("reader");
            try {
                await html5QrCode.start({ facingMode: "environment" }, { fps: 10 }, (decodedText) => {
                    fetchProduct(decodedText);
                    html5QrCode.stop();
                    readerEl.style.display = 'none';
                });
            } catch (err) {
                console.error(err);
                alert('Tidak dapat mengakses kamera');
                readerEl.style.display = 'none';
            }
        } else {
            readerEl.style.display = 'none';
        }
    });

    function fetchProduct(code) {
        if (!code) return;
        resultEl.innerHTML = 'Mencari...';

        fetch("{{ route('api.products.scan') }}?code=" + encodeURIComponent(code))
            .then(r => r.json())
            .then(data => {
                if (data.error) {
                    resultEl.innerHTML = '<div class="text-red-600">' + data.error + '</div>';
                    return;
                }
                const p = data.product;
                resultEl.innerHTML = `
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="font-semibold">${p.name}</div>
                        <div>SKU: ${p.sku}</div>
                        <div>Qty: ${p.quantity}</div>
                        <div class="mt-2">Harga: ${currencyFormatter.format(p.price)}</div>
                    </div>
                `;
            })
            .catch(err => {
                resultEl.innerHTML = '<div class="text-red-600">Terjadi kesalahan</div>';
                console.error(err);
            });
    }
</script>

@endsection
