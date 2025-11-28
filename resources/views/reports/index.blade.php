@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold">Laporan Inventori</h2>
        <div>
            <a href="{{ route('reports.export') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Export CSV</a>
        </div>
    </div>

    <div class="mb-6">
        <h3 class="font-semibold">Total Nilai Inventori</h3>
        <p class="text-lg font-bold text-green-600">Rp {{ number_format($totalValue ?? 0, 0, ',', '.') }}</p>
    </div>

    <div>
        <h3 class="font-semibold mb-2">Nilai per Kategori</h3>
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Kategori</th>
                    <th class="px-4 py-2 text-left">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byCategory as $row)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $row->category->name ?? 'Unknown' }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($row->value ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
