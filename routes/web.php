<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Stock In & Out (Owner & Staff)
    Route::resource('stock-ins', StockInController::class)->except(['show']);
    Route::resource('stock-outs', StockOutController::class)->except(['show']);
    
    // Owner only routes
    Route::middleware(['role:owner'])->group(function () {
        // Categories
        Route::resource('categories', CategoryController::class)->except(['show']);
        
        // Products
        Route::resource('products', ProductController::class);
        
        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
        Route::get('/reports/transactions', [ReportController::class, 'transactions'])->name('reports.transactions');
        Route::get('/reports/export-stock-pdf', [ReportController::class, 'exportStockPdf'])->name('reports.export-stock-pdf');
        Route::get('/reports/export-stock-excel', [ReportController::class, 'exportStockExcel'])->name('reports.export-stock-excel');
        Route::get('/reports/export-transactions-pdf', [ReportController::class, 'exportTransactionsPdf'])->name('reports.export-transactions-pdf');
        Route::get('/reports/export-transactions-excel', [ReportController::class, 'exportTransactionsExcel'])->name('reports.export-transactions-excel');
        
        // Users management
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/users/register', [RegisterController::class, 'showRegister'])->name('users.register');
        Route::post('/users/register', [RegisterController::class, 'register']);
    });
});
