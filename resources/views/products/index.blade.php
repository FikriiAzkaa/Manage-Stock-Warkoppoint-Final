@extends('layouts.app')

@section('title', 'Produk')
@section('page-title', 'Manajemen Produk')
@section('page-subtitle', 'Kelola semua produk dalam sistem')

@section('content')
<div class="space-y-6">
    <!-- Header & Add Button -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Produk</h2>
            <p class="text-sm text-gray-500 mt-1">Total {{ $products->total() }} produk</p>
        </div>
        <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all font-medium">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            <span>Tambah Produk</span>
        </a>
    </div>
    
    <!-- Search & Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center gap-2 mb-4">
            <i data-lucide="search" class="w-5 h-5 text-gray-600"></i>
            <h3 class="font-semibold text-gray-900">Cari & Filter Produk</h3>
        </div>
        <form action="{{ route('products.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari nama atau SKU..."
                class="px-4 py-2.5 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all"
            >
            <select 
                name="category_id"
                class="px-4 py-2.5 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all"
            >
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all font-medium">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Cari</span>
            </button>
        </form>
    </div>
    
    <!-- Products Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        @if($products->count() > 0)
            <!-- Desktop Table View (hidden on mobile) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Produk</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Stok</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Harga</th>
                            <th class="text-center py-4 px-4 text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="border-t border-gray-100 hover:bg-amber-50/30 transition-colors">
                            <td class="py-4 px-4">
                                <p class="font-semibold text-gray-900">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">SKU: {{ $product->sku }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-3 py-1.5 text-xs bg-amber-100 text-amber-800 rounded-lg font-medium">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-base {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $product->current_stock }} {{ $product->unit }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Min: {{ $product->min_stock }} {{ $product->unit }}</p>
                            </td>
                            <td class="py-4 px-4 text-sm">
                                <p class="text-gray-600">Beli: <span class="font-semibold text-gray-900">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</span></p>
                                <p class="text-gray-600 mt-1">Jual: <span class="font-semibold text-gray-900">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</span></p>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="inline-flex items-center justify-center w-9 h-9 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Detail">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center justify-center w-9 h-9 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Edit">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline-flex" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (visible only on mobile) -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($products as $product)
                <div class="p-4 hover:bg-amber-50/30 transition-colors">
                    <!-- Product Name & SKU -->
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 text-base">{{ $product->name }}</h3>
                            <p class="text-xs text-gray-500 mt-1">SKU: {{ $product->sku }}</p>
                        </div>
                        <span class="px-2.5 py-1 text-xs bg-amber-100 text-amber-800 rounded-lg font-medium ml-2">
                            {{ $product->category->name }}
                        </span>
                    </div>

                    <!-- Stock & Price Info -->
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs text-gray-500 mb-1">Stok Tersedia</p>
                            <p class="font-bold text-lg {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $product->current_stock }} {{ $product->unit }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">Min: {{ $product->min_stock }} {{ $product->unit }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-xs text-gray-500 mb-1">Harga</p>
                            <p class="text-xs text-gray-600">Beli: <span class="font-semibold text-gray-900 text-sm block">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</span></p>
                            <p class="text-xs text-gray-600 mt-1">Jual: <span class="font-semibold text-gray-900 text-sm block">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</span></p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <a href="{{ route('products.show', $product) }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-all shadow-sm text-sm font-medium">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                            <span>Detail</span>
                        </a>
                        <a href="{{ route('products.edit', $product) }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all shadow-sm text-sm font-medium">
                            <i data-lucide="edit-2" class="w-4 h-4"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all shadow-sm text-sm font-medium">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="p-6 border-t border-gray-100 bg-gray-50">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="inbox" class="w-10 h-10 text-gray-400"></i>
                </div>
                <p class="text-lg font-semibold text-gray-900 mb-2">Tidak Ada Produk</p>
                <p class="text-sm text-gray-500 mb-4">Tidak ada produk ditemukan sesuai pencarian Anda.</p>
                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all font-medium">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Tambah produk pertama</span>
                </a>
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
