@extends('layouts.app')

@section('title', 'Dashboard Staff')
@section('page-title', 'Dashboard Staff')
@section('page-subtitle', 'Kelola stok produk dengan mudah dan cepat')

@section('content')
<div class="space-y-6">
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:gap-6">
        <a href="{{ route('stock-ins.create') }}" class="group block bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-5 sm:p-6 hover:from-green-600 hover:to-green-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105 duration-200">
            <div class="flex items-center justify-between text-white">
                <div class="flex-1">
                    <h3 class="text-lg sm:text-xl font-bold mb-1 sm:mb-2">Stok Masuk</h3>
                    <p class="text-xs sm:text-sm text-green-100">Tambah stok produk baru</p>
                    <div class="mt-3 sm:mt-4 inline-flex items-center gap-2 text-xs sm:text-sm font-semibold">
                        <span>Mulai Input</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 rounded-xl sm:rounded-2xl flex items-center justify-center backdrop-blur-sm shrink-0">
                    <i data-lucide="arrow-down-to-line" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                </div>
            </div>
        </a>
        
        <a href="{{ route('stock-outs.create') }}" class="group block bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-5 sm:p-6 hover:from-red-600 hover:to-red-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105 duration-200">
            <div class="flex items-center justify-between text-white">
                <div class="flex-1">
                    <h3 class="text-lg sm:text-xl font-bold mb-1 sm:mb-2">Stok Keluar</h3>
                    <p class="text-xs sm:text-sm text-red-100">Catat stok keluar produk</p>
                    <div class="mt-3 sm:mt-4 inline-flex items-center gap-2 text-xs sm:text-sm font-semibold">
                        <span>Mulai Input</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-white/20 rounded-xl sm:rounded-2xl flex items-center justify-center backdrop-blur-sm shrink-0">
                    <i data-lucide="arrow-up-from-line" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Products List -->
    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 border border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 sm:mb-6 gap-3">
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Daftar Produk & Stok</h3>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Monitor stok produk secara real-time</p>
            </div>
            <div class="p-2.5 sm:p-3 gradient-coffee rounded-xl inline-flex w-fit">
                <i data-lucide="package-search" class="w-5 h-5 sm:w-6 sm:h-6 text-white"></i>
            </div>
        </div>
        
        <!-- Search & Filter -->
        <div class="mb-6 bg-gray-50 rounded-xl p-4 border border-gray-200">
            <form action="{{ route('dashboard') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <!-- Search -->
                    <div class="lg:col-span-2">
                        <label class="text-xs font-medium text-gray-600 mb-1.5 block">Cari Produk</label>
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}"
                                placeholder="Cari nama produk atau SKU..."
                                class="w-full pl-10 pr-4 py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all"
                            >
                            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        </div>
                    </div>
                    
                    <!-- Category Filter -->
                    <div>
                        <label class="text-xs font-medium text-gray-600 mb-1.5 block">Kategori</label>
                        <select name="category_id" class="w-full px-3 py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Stock Status Filter -->
                    <div>
                        <label class="text-xs font-medium text-gray-600 mb-1.5 block">Status Stok</label>
                        <select name="stock_status" class="w-full px-3 py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all">
                            <option value="">Semua Status</option>
                            <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Menipis</option>
                            <option value="empty" {{ request('stock_status') == 'empty' ? 'selected' : '' }}>Habis</option>
                        </select>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all font-medium text-sm">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                        <span>Terapkan Filter</span>
                    </button>
                    @if(request()->hasAny(['search', 'category_id', 'stock_status']))
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-all font-medium text-sm">
                            <i data-lucide="x" class="w-4 h-4"></i>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>
        
        @if($products->count() > 0)
            <!-- Search/Filter Result Info -->
            @if(request()->hasAny(['search', 'category_id', 'stock_status']))
                <div class="mb-4 flex flex-col sm:flex-row items-start sm:items-center justify-between px-3 sm:px-4 py-2.5 sm:py-3 bg-amber-50 border border-amber-200 rounded-xl gap-2">
                    <div class="flex items-center gap-2 text-xs sm:text-sm">
                        <i data-lucide="info" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-amber-600"></i>
                        <span class="text-amber-800">
                            Menampilkan <strong>{{ $products->total() }}</strong> produk
                            @if(request('search'))
                                dengan kata kunci "<strong>{{ request('search') }}</strong>"
                            @endif
                        </span>
                    </div>
                    <a href="{{ route('dashboard') }}" class="text-amber-700 hover:text-amber-900 font-medium text-xs sm:text-sm">
                        Lihat Semua
                    </a>
                </div>
            @endif
            
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Produk</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Stok</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Harga Jual</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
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
                            <td class="py-3 px-4">
                                <p class="font-bold text-sm {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $product->current_stock }} {{ $product->unit }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Min: {{ $product->min_stock }} {{ $product->unit }}</p>
                            </td>
                            <td class="py-3 px-4 text-sm font-semibold text-gray-900">
                                Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                @if($product->current_stock == 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-red-100 text-red-700 rounded-lg font-semibold">
                                        <i data-lucide="x-circle" class="w-3 h-3"></i>
                                        Habis
                                    </span>
                                @elseif($product->isLowStock())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-orange-100 text-orange-700 rounded-lg font-semibold">
                                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                        Menipis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs bg-green-100 text-green-700 rounded-lg font-semibold">
                                        <i data-lucide="check-circle" class="w-3 h-3"></i>
                                        Tersedia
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
                @foreach($products as $product)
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
                        @elseif($product->isLowStock())
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-orange-100 text-orange-700 rounded-md font-semibold ml-2">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                Menipis
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-green-100 text-green-700 rounded-md font-semibold ml-2">
                                <i data-lucide="check-circle" class="w-3 h-3"></i>
                                Tersedia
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
                            <p class="text-xs text-gray-500 mb-0.5">Stok</p>
                            <p class="font-bold text-sm {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $product->current_stock }} {{ $product->unit }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">Min: {{ $product->min_stock }}</p>
                        </div>
                        <div class="bg-green-50 rounded-lg p-2">
                            <p class="text-xs text-gray-500 mb-0.5">Harga Jual</p>
                            <p class="font-semibold text-sm text-gray-900">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-4 sm:mt-6">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="{{ request()->hasAny(['search', 'category_id', 'stock_status']) ? 'search-x' : 'package-x' }}" class="w-10 h-10 text-gray-400"></i>
                </div>
                @if(request()->hasAny(['search', 'category_id', 'stock_status']))
                    <p class="text-lg font-semibold text-gray-900 mb-2">Produk Tidak Ditemukan</p>
                    <p class="text-sm text-gray-500 mb-4">Tidak ada produk yang sesuai dengan pencarian atau filter Anda.</p>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-all font-medium text-sm">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Lihat Semua Produk</span>
                    </a>
                @else
                    <p class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Produk</p>
                    <p class="text-sm text-gray-500">Silakan hubungi owner untuk menambahkan produk.</p>
                @endif
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Initialize Lucide icons for dynamic content
    lucide.createIcons();
</script>
@endpush
@endsection
