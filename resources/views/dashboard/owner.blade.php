@extends('layouts.app')

@section('title', 'Dashboard Owner')
@section('page-title', 'Dashboard Owner')
@section('page-subtitle', 'Selamat datang kembali! Berikut ringkasan bisnis Anda.')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
        <!-- Total Products -->
        <div class="bg-linear-to-br from-amber-600 to-amber-700 rounded-2xl shadow-lg p-5 sm:p-6 text-white transform hover:scale-105 transition-transform duration-200">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-xs sm:text-sm text-amber-100 mb-1 sm:mb-2 font-medium">Total Produk</p>
                    <h3 class="text-3xl sm:text-4xl font-bold">{{ $totalProducts }}</h3>
                    <p class="text-xs text-amber-100 mt-1 sm:mt-2">Produk aktif</p>
                </div>
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 rounded-xl sm:rounded-2xl flex items-center justify-center backdrop-blur-sm shrink-0">
                    <i data-lucide="package" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                </div>
            </div>
        </div>
        
        <!-- Low Stock Products -->
        <div class="bg-linear-to-br from-red-500 to-red-600 rounded-2xl shadow-lg p-5 sm:p-6 text-white transform hover:scale-105 transition-transform duration-200">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-xs sm:text-sm text-red-100 mb-1 sm:mb-2 font-medium">Stok Menipis</p>
                    <h3 class="text-3xl sm:text-4xl font-bold">{{ $lowStockProducts }}</h3>
                    <p class="text-xs text-red-100 mt-1 sm:mt-2">Perlu restock</p>
                </div>
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 rounded-xl sm:rounded-2xl flex items-center justify-center backdrop-blur-sm shrink-0">
                    <i data-lucide="alert-triangle" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                </div>
            </div>
        </div>
        
        <!-- Today's Transactions -->
        <div class="bg-linear-to-br from-green-500 to-green-600 rounded-2xl shadow-lg p-5 sm:p-6 text-white transform hover:scale-105 transition-transform duration-200">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-xs sm:text-sm text-green-100 mb-1 sm:mb-2 font-medium">Transaksi Hari Ini</p>
                    <h3 class="text-3xl sm:text-4xl font-bold">{{ $todayTransactions }}</h3>
                    <p class="text-xs text-green-100 mt-1 sm:mt-2">Total transaksi</p>
                </div>
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 rounded-xl sm:rounded-2xl flex items-center justify-center backdrop-blur-sm shrink-0">
                    <i data-lucide="trending-up" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Chart: Stock In vs Stock Out (Last 7 Days) -->
    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 sm:mb-6 gap-3">
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Analisis Stok</h3>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Stok masuk vs keluar 7 hari terakhir</p>
            </div>
            <div class="p-2.5 sm:p-3 gradient-coffee rounded-xl inline-flex w-fit">
                <i data-lucide="bar-chart-3" class="w-5 h-5 sm:w-6 sm:h-6 text-white"></i>
            </div>
        </div>
        <div class="relative" style="height: 280px; width: 100%;">
            <canvas id="stockChart"></canvas>
        </div>
    </div>
    
    <!-- Low Stock Products Table -->
    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 sm:mb-6 gap-3">
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Produk dengan Stok Menipis</h3>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Daftar produk yang perlu segera direstock</p>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all text-xs sm:text-sm font-medium shadow-md w-full sm:w-auto">
                <span>Lihat Semua</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
            </a>
        </div>
        
        @if($lowStockList->count() > 0)
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200 bg-linear-to-r from-gray-50 to-gray-100">
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Produk</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Stok Saat Ini</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Min. Stok</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockList as $product)
                        <tr class="border-b border-gray-100 hover:bg-amber-50/50 transition-colors">
                            <td class="py-3 px-4">
                                <p class="font-semibold text-gray-900 text-sm">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">SKU: {{ $product->sku }}</p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 text-xs bg-amber-100 text-amber-800 rounded-lg font-medium">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-sm font-bold {{ $product->current_stock == 0 ? 'text-red-600' : 'text-orange-600' }}">
                                {{ $product->current_stock }} {{ $product->unit }}
                            </td>
                            <td class="py-3 px-4 text-sm text-gray-600 font-medium">{{ $product->min_stock }} {{ $product->unit }}</td>
                            <td class="py-3 px-4">
                                @if($product->current_stock == 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-red-100 text-red-700 rounded-lg font-semibold">
                                        <i data-lucide="x-circle" class="w-3 h-3"></i>
                                        Habis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-orange-100 text-orange-700 rounded-lg font-semibold">
                                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                        Menipis
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($lowStockList as $product)
                <div class="p-3 hover:bg-amber-50/50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 text-sm">{{ $product->name }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">SKU: {{ $product->sku }}</p>
                        </div>
                        @if($product->current_stock == 0)
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-red-100 text-red-700 rounded-md font-semibold ml-2">
                                <i data-lucide="x-circle" class="w-3 h-3"></i>
                                Habis
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-orange-100 text-orange-700 rounded-md font-semibold ml-2">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                Menipis
                            </span>
                        @endif
                    </div>
                    
                    <div class="mb-2">
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-800 rounded-md text-xs font-medium">
                            <i data-lucide="tag" class="w-3 h-3"></i>
                            {{ $product->category->name }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-xs text-gray-500 mb-0.5">Stok Saat Ini</p>
                            <p class="font-bold text-sm {{ $product->current_stock == 0 ? 'text-red-600' : 'text-orange-600' }}">
                                {{ $product->current_stock }} {{ $product->unit }}
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-xs text-gray-500 mb-0.5">Min. Stok</p>
                            <p class="font-semibold text-sm text-gray-700">{{ $product->min_stock }} {{ $product->unit }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="check-circle" class="w-10 h-10 text-green-600"></i>
                </div>
                <p class="text-lg font-semibold text-gray-900 mb-2">Semua Stok Aman!</p>
                <p class="text-sm text-gray-500">Semua produk memiliki stok yang cukup.</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons for dynamic content
    lucide.createIcons();
    
    // Stock In vs Stock Out Chart
    const ctx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($last7Days),
            datasets: [
                {
                    label: 'Stok Masuk',
                    data: @json($stockInData),
                    borderColor: '#6F4E37',
                    backgroundColor: 'rgba(111, 78, 55, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#6F4E37',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                },
                {
                    label: 'Stok Keluar',
                    data: @json($stockOutData),
                    borderColor: '#C8A97E',
                    backgroundColor: 'rgba(200, 169, 126, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#C8A97E',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            family: 'Inter',
                            size: window.innerWidth < 640 ? 11 : 13,
                            weight: 600
                        },
                        padding: window.innerWidth < 640 ? 10 : 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: {
                        family: 'Inter',
                        size: 13,
                        weight: 600
                    },
                    bodyFont: {
                        family: 'Inter',
                        size: 12
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: window.innerWidth < 640 ? 9 : 11
                        },
                        padding: window.innerWidth < 640 ? 5 : 10
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: window.innerWidth < 640 ? 9 : 11
                        },
                        padding: window.innerWidth < 640 ? 5 : 10,
                        maxRotation: window.innerWidth < 640 ? 45 : 0,
                        minRotation: window.innerWidth < 640 ? 45 : 0
                    }
                }
            }
        }
    });

    // Handle window resize for responsive chart
    window.addEventListener('resize', function() {
        stockChart.options.plugins.legend.labels.font.size = window.innerWidth < 640 ? 11 : 13;
        stockChart.options.plugins.legend.labels.padding = window.innerWidth < 640 ? 10 : 20;
        stockChart.options.scales.y.ticks.font.size = window.innerWidth < 640 ? 9 : 11;
        stockChart.options.scales.y.ticks.padding = window.innerWidth < 640 ? 5 : 10;
        stockChart.options.scales.x.ticks.font.size = window.innerWidth < 640 ? 9 : 11;
        stockChart.options.scales.x.ticks.padding = window.innerWidth < 640 ? 5 : 10;
        stockChart.options.scales.x.ticks.maxRotation = window.innerWidth < 640 ? 45 : 0;
        stockChart.options.scales.x.ticks.minRotation = window.innerWidth < 640 ? 45 : 0;
        stockChart.update();
    });
</script>
@endpush
@endsection
