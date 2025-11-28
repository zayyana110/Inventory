<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;

class OutstockController extends Controller
{
    public function create()
    {
        $products = Product::where('quantity', '>', 0)->get();
        return view('outstock.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $product = Product::find($validated['product_id']);

        if ($product->quantity < $validated['quantity']) {
            return redirect()->back()->withErrors([
                'quantity' => 'Stok tidak cukup. Stok tersedia: ' . $product->quantity,
            ])->withInput();
        }

        $product->decrement('quantity', $validated['quantity']);

        StockMovement::create([
            'product_id' => $validated['product_id'],
            'type' => 'out',
            'quantity' => $validated['quantity'],
            'reference' => $validated['reference'] ?? 'POS',
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('outstock.success')->with('success', 'Barang berhasil dicatat keluar');
    }

    public function success()
    {
        return view('outstock.success');
    }
}
