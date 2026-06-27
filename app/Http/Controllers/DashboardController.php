<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard berdasarkan role user
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isOwner()) {
            return $this->ownerDashboard();
        } else {
            return $this->staffDashboard($request);
        }
    }

    /**
     * Dashboard owner dengan statistik dan grafik
     */
    private function ownerDashboard()
    {
        // Total produk aktif
        $totalProducts = Product::count();

        // Total produk stok menipis
        $lowStockProducts = Product::whereRaw('current_stock <= min_stock')->count();

        // Transaksi hari ini
        $today = Carbon::today()->toDateString();
        $todayTransactions = StockIn::where('date', $today)->count() 
            + StockOut::where('date', $today)->count();

        // Data grafik: 7 hari terakhir stok masuk vs stok keluar
        $last7Days = [];
        $stockInData = [];
        $stockOutData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = $date->format('d M');
            $dateString = $date->toDateString();
            
            $stockInData[] = StockIn::where('date', $dateString)->sum('quantity');
            $stockOutData[] = StockOut::where('date', $dateString)->sum('quantity');
        }

        // Low stock products table
        $lowStockList = Product::with('category')
            ->whereRaw('current_stock <= min_stock')
            ->orderBy('current_stock', 'asc')
            ->limit(10)
            ->get();

        return view('dashboard.owner', compact(
            'totalProducts',
            'lowStockProducts',
            'todayTransactions',
            'last7Days',
            'stockInData',
            'stockOutData',
            'lowStockList'
        ));
    }

    /**
     * Staff dashboard with products list and quick actions
     */
    private function staffDashboard(Request $request)
    {
        // Query products with search and filters
        $query = Product::with('category');

        // Search by name or SKU
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'empty':
                    $query->where('current_stock', 0);
                    break;
                case 'low':
                    $query->whereRaw('current_stock > 0 AND current_stock <= min_stock');
                    break;
                case 'available':
                    $query->whereRaw('current_stock > min_stock');
                    break;
            }
        }

        $products = $query->orderBy('name')->paginate(20)->appends($request->query());
        
        // Get categories for filter dropdown
        $categories = \App\Models\Category::orderBy('name')->get();

        // Low stock alert count
        $lowStockCount = Product::whereRaw('current_stock <= min_stock')->count();

        return view('dashboard.staff', compact('products', 'categories', 'lowStockCount'));
    }
}
