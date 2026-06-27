<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    /**
     * Tampilkan riwayat stok masuk dengan filter
     */
    public function index(Request $request)
    {
        $query = StockIn::with(['product', 'user']);

        // Filter berdasarkan rentang tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // Filter berdasarkan produk
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $stockIns = $query->latest('date')->paginate(15);
        $products = Product::orderBy('name')->get();

        return view('stock-ins.index', compact('stockIns', 'products'));
    }

    /**
     * Tampilkan form untuk membuat stok masuk baru
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('stock-ins.create', compact('products'));
    }

    /**
     * Simpan stok masuk dan update stok produk
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            // Buat record stok masuk
            $validated['user_id'] = Auth::id();
            StockIn::create($validated);

            // Update stok produk
            $product = Product::findOrFail($validated['product_id']);
            $product->increment('current_stock', $validated['quantity']);
        });

        return redirect()->route('stock-ins.index')->with('success', 'Stok masuk berhasil ditambahkan.');
    }

    /**
     * Tampilkan form untuk edit stok masuk
     */
    public function edit(StockIn $stockIn)
    {
        $products = Product::orderBy('name')->get();
        return view('stock-ins.edit', compact('stockIn', 'products'));
    }

    /**
     * Update stok masuk dan sesuaikan stok produk
     */
    public function update(Request $request, StockIn $stockIn)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $stockIn) {
            $product = Product::findOrFail($stockIn->product_id);
            
            // Kembalikan quantity lama
            $product->decrement('current_stock', $stockIn->quantity);
            
            // Terapkan quantity baru
            if ($validated['product_id'] == $stockIn->product_id) {
                $product->increment('current_stock', $validated['quantity']);
            } else {
                // Produk berubah, update kedua produk
                $newProduct = Product::findOrFail($validated['product_id']);
                $newProduct->increment('current_stock', $validated['quantity']);
            }

            // Update record stok masuk
            $stockIn->update($validated);
        });

        return redirect()->route('stock-ins.index')->with('success', 'Stok masuk berhasil diupdate.');
    }

    /**
     * Hapus stok masuk dan kembalikan stok produk
     */
    public function destroy(StockIn $stockIn)
    {
        DB::transaction(function () use ($stockIn) {
            // Kembalikan stok produk
            $product = Product::findOrFail($stockIn->product_id);
            $product->decrement('current_stock', $stockIn->quantity);

            // Hapus record
            $stockIn->delete();
        });

        return redirect()->route('stock-ins.index')->with('success', 'Stok masuk berhasil dihapus.');
    }
}
