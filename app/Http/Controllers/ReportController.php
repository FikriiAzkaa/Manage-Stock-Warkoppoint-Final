<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman index laporan
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Tampilkan laporan stok saat ini
     */
    public function stock(Request $request)
    {
        $query = Product::with('category');

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan status stok
        if ($request->filled('stock_status')) {
            if ($request->stock_status == 'low') {
                $query->whereRaw('current_stock <= min_stock');
            } elseif ($request->stock_status == 'normal') {
                $query->whereRaw('current_stock > min_stock');
            }
        }

        $products = $query->orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('reports.stock', compact('products', 'categories'));
    }

    /**
     * Tampilkan laporan transaksi
     */
    public function transactions(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $stockIns = StockIn::with(['product', 'user'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        $stockOuts = StockOut::with(['product', 'user'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        return view('reports.transactions', compact('stockIns', 'stockOuts', 'startDate', 'endDate'));
    }

    /**
     * Export laporan stok ke PDF
     */
    public function exportStockPdf(Request $request)
    {
        $query = Product::with('category');

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan status stok
        if ($request->filled('stock_status')) {
            if ($request->stock_status == 'low') {
                $query->whereRaw('current_stock <= min_stock');
            } elseif ($request->stock_status == 'normal') {
                $query->whereRaw('current_stock > min_stock');
            }
        }

        $products = $query->orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();

        $pdf = Pdf::loadView('reports.stock-pdf', compact('products', 'categories'))
            ->setPaper('a4', 'landscape')
            ->setOption('margin-top', 10)
            ->setOption('margin-right', 10)
            ->setOption('margin-bottom', 10)
            ->setOption('margin-left', 10);

        $filename = 'Laporan-Stok-' . now()->format('Y-m-d-His') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Export laporan stok ke Excel
     */
    public function exportStockExcel(Request $request)
    {
        // Method ini sudah tidak digunakan, redirect ke PDF
        return redirect()->route('reports.export-stock-pdf', $request->all());
    }

    /**
     * Export laporan transaksi ke PDF
     */
    public function exportTransactionsPdf(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $stockIns = StockIn::with(['product', 'user'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        $stockOuts = StockOut::with(['product', 'user'])
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.transactions-pdf', compact('stockIns', 'stockOuts', 'startDate', 'endDate'))
            ->setPaper('a4', 'landscape')
            ->setOption('margin-top', 10)
            ->setOption('margin-right', 10)
            ->setOption('margin-bottom', 10)
            ->setOption('margin-left', 10);

        $filename = 'Laporan-Transaksi-' . date('Ymd', strtotime($startDate)) . '-' . date('Ymd', strtotime($endDate)) . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Export laporan transaksi ke Excel
     */
    public function exportTransactionsExcel(Request $request)
    {
        // Method ini sudah tidak digunakan, redirect ke PDF
        return redirect()->route('reports.export-transactions-pdf', $request->all());
    }
}
