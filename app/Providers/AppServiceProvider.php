<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register aplikasi services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap aplikasi services.
     */
    public function boot(): void
    {
        // Bagikan data notifikasi stok menipis ke semua views
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $lowStockCount = Product::whereRaw('current_stock <= min_stock')->count();
                $view->with('lowStockCount', $lowStockCount);
            }
        });
    }
}
