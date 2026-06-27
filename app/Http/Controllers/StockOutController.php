<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    /**
     * Tampilkan riwayat stok keluar dengan filter
     */
    public function index(Request $request)
    {
        $query = StockOut::with(['product', 'user']);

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

        $stockOuts = $query->latest('date')->paginate(15);
        $products = Product::orderBy('name')->get();

        return view('stock-outs.index', compact('stockOuts', 'products'));
    }

    /**
     * Tampilkan form untuk membuat stok keluar baru
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('stock-outs.create', compact('products'));
    }

    /**
     * Simpan stok keluar dan update stok produk dengan validasi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|in:sold,damaged,expired,other',
            'date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        // Cek apakah stok mencukupi (warning saja, tetap bisa input)
        $product = Product::findOrFail($validated['product_id']);
        if ($product->current_stock < $validated['quantity']) {
            return back()
                ->withInput()
                ->with('warning', 'Perhatian: Stok yang akan dikeluarkan (' . $validated['quantity'] . ') melebihi stok tersedia (' . $product->current_stock . '). Stok akan menjadi negatif.');
        }

        DB::transaction(function () use ($validated, $product) {
            // Buat record stok keluar
            $validated['user_id'] = Auth::id();
            StockOut::create($validated);

            // Update stok produk
            $product->decrement('current_stock', $validated['quantity']);
        });

        return redirect()->route('stock-outs.index')->with('success', 'Stok keluar berhasil ditambahkan.');
    }

    /**
     * Tampilkan form untuk edit stok keluar
     */
    public function edit(StockOut $stockOut)
    {
        $products = Product::orderBy('name')->get();
        return view('stock-outs.edit', compact('stockOut', 'products'));
    }

    /**
     * Update stok keluar dan sesuaikan stok produk
     */
    public function update(Request $request, StockOut $stockOut)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|in:sold,damaged,expired,other',
            'date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $stockOut) {
            $product = Product::findOrFail($stockOut->product_id);
            
            // Kembalikan quantity lama
            $product->increment('current_stock', $stockOut->quantity);
            
            // Cek apakah quantity baru mencukupi
            if ($validated['product_id'] == $stockOut->product_id) {
                if ($product->current_stock < $validated['quantity']) {
                    throw new \Exception('Stok tidak mencukupi. Stok tersedia: ' . $product->current_stock);
                }
                $product->decrement('current_stock', $validated['quantity']);
            } else {
                // Produk berubah, update kedua produk
                $newProduct = Product::findOrFail($validated['product_id']);
                if ($newProduct->current_stock < $validated['quantity']) {
                    throw new \Exception('Stok tidak mencukupi. Stok tersedia: ' . $newProduct->current_stock);
                }
                $newProduct->decrement('current_stock', $validated['quantity']);
            }

            // Update record stok keluar
            $stockOut->update($validated);
        });

        return redirect()->route('stock-outs.index')->with('success', 'Stok keluar berhasil diupdate.');
    }

    /**
     * Hapus stok keluar dan kembalikan stok produk
     */
    public function destroy(StockOut $stockOut)
    {
        DB::transaction(function () use ($stockOut) {
            // Kembalikan stok produk
            $product = Product::findOrFail($stockOut->product_id);
            $product->increment('current_stock', $stockOut->quantity);

            // Hapus record
            $stockOut->delete();
        });

        return redirect()->route('stock-outs.index')->with('success', 'Stok keluar berhasil dihapus.');
    }
}
