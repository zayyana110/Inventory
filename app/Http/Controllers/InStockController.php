<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class InStockController extends Controller
{
    public function create()
    {
        $products = Product::all();
        return view('instock.create', compact('products'));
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
        $product->increment('quantity', $validated['quantity']);

        StockMovement::create([
            'product_id' => $validated['product_id'],
            'type' => 'in',
            'quantity' => $validated['quantity'],
            'reference' => $validated['reference'] ?? 'IN',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('instock.success')->with('success', 'Stok berhasil ditambahkan');
    }

    public function success()
    {
        return view('instock.success');
    }
}
