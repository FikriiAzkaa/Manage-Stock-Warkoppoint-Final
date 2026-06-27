@extends('layouts.app')

@section('title', 'Laporan Stok')
@section('page-title', 'Laporan Stok')

@section('content')
<div class="space-y-6">
    <!-- Header & Export -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors text-gray-700 hover:text-gray-900">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h2 class="text-xl sm:text-2xl font-bold text-coffee">Laporan Stok Produk</h2>
        </div>
        <a href="{{ route('reports.export-stock-pdf') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md hover:shadow-lg text-sm font-medium">
            <i data-lucide="file-text" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            <span class="font-semibold">Export PDF</span>
        </a>
    </div>
    
    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <div class="flex items-center gap-2 mb-3">
            <i data-lucide="filter" class="w-4 h-4 text-gray-600"></i>
            <h3 class="font-semibold text-gray-900 text-sm">Filter Laporan</h3>
        </div>
        <form action="{{ route('reports.stock') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <select name="category_id" class="px-3 sm:px-4 py-2 border-2 border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <select name="stock_status" class="px-3 sm:px-4 py-2 border-2 border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent">
                <option value="">Semua Status</option>
                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="normal" {{ request('stock_status') == 'normal' ? 'selected' : '' }}>Stok Normal</option>
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-coffee text-white rounded-lg hover:bg-coffee-dark text-sm font-medium">
                <i data-lucide="search" class="w-4 h-4"></i>
                <span>Filter</span>
            </button>
        </form>
    </div>
    
    <!-- Stock Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        @if($products->count() > 0)
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">SKU</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Produk</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Stok</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Min. Stok</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Harga Beli</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Harga Jual</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="border-t border-gray-100 hover:bg-amber-50/30 transition-colors">
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $product->sku }}</td>
                            <td class="py-4 px-4 font-medium text-sm">{{ $product->name }}</td>
                            <td class="py-4 px-4 text-sm">{{ $product->category->name }}</td>
                            <td class="py-4 px-4 font-semibold text-sm {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $product->current_stock }} {{ $product->unit }}
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $product->min_stock }} {{ $product->unit }}</td>
                            <td class="py-4 px-4 text-sm">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-4 text-sm">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-4">
                                @if($product->current_stock == 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-red-100 text-red-800 rounded-lg font-medium">
                                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                        Habis
                                    </span>
                                @elseif($product->isLowStock())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-orange-100 text-orange-800 rounded-lg font-medium">
                                        <i data-lucide="alert-triangle" class="w-3 h-3"></i>
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-green-100 text-green-800 rounded-lg font-medium">
                                        <i data-lucide="check-circle" class="w-3 h-3"></i>
                                        Normal
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile/Tablet Card View -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($products as $product)
                <div class="p-3 hover:bg-amber-50/30 transition-colors">
                    <!-- Header: Name & Status -->
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-900 text-sm">{{ $product->name }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">SKU: {{ $product->sku }}</p>
                        </div>
                        @if($product->current_stock == 0)
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-red-100 text-red-800 rounded-md font-medium ml-2">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                Habis
                            </span>
                        @elseif($product->isLowStock())
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-orange-100 text-orange-800 rounded-md font-medium ml-2">
                                <i data-lucide="alert-triangle" class="w-3 h-3"></i>
                                Menipis
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-green-100 text-green-800 rounded-md font-medium ml-2">
                                <i data-lucide="check-circle" class="w-3 h-3"></i>
                                Normal
                            </span>
                        @endif
                    </div>

                    <div class="mb-2">
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-800 rounded-md text-xs font-medium">
                            <i data-lucide="tag" class="w-3 h-3"></i>
                            {{ $product->category->name }}
                        </span>
                    </div>

                    <!-- Stock Info Grid -->
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-xs text-gray-500 mb-0.5">Stok Saat Ini</p>
                            <p class="font-bold text-sm {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $product->current_stock }} {{ $product->unit }}
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-xs text-gray-500 mb-0.5">Min. Stok</p>
                            <p class="font-semibold text-sm text-gray-700">{{ $product->min_stock }} {{ $product->unit }}</p>
                        </div>
                    </div>

                    <!-- Price Info -->
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-blue-50 rounded-lg p-2">
                            <p class="text-xs text-gray-600 mb-0.5">Harga Beli</p>
                            <p class="font-semibold text-sm text-gray-900">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-2">
                            <p class="text-xs text-gray-600 mb-0.5">Harga Jual</p>
                            <p class="font-semibold text-sm text-gray-900">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="package-x" class="w-8 h-8 text-gray-400"></i>
                </div>
                <p class="font-semibold text-gray-900">Tidak ada data stok</p>
                <p class="text-sm mt-1">Silakan sesuaikan filter atau tambah produk baru</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    lucide.createIcons();
</script>
@endpush
@endsection
