@extends('layouts.app')

@section('title', 'Riwayat Stok Masuk')
@section('page-title', 'Riwayat Stok Masuk')
@section('page-subtitle', 'Kelola dan monitor semua transaksi stok masuk')

@section('content')
<div class="space-y-6">
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Riwayat Stok Masuk</h2>
            <p class="text-sm text-gray-500 mt-1">Total {{ $stockIns->total() }} transaksi</p>
        </div>
        <a href="{{ route('stock-ins.create') }}" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all shadow-md font-medium text-sm sm:text-base whitespace-nowrap">
            <i data-lucide="plus-circle" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            <span>Tambah Stok Masuk</span>
        </a>
    </div>
    
    <!-- Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center gap-2 mb-4">
            <i data-lucide="filter" class="w-5 h-5 text-gray-600"></i>
            <h3 class="font-semibold text-gray-900">Filter Data</h3>
        </div>
        <form action="{{ route('stock-ins.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div>
                <label class="text-xs font-medium text-gray-600 mb-1.5 block">Tanggal Mulai</label>
                <input 
                    type="date" 
                    name="start_date" 
                    value="{{ request('start_date') }}"
                    class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all"
                >
            </div>
            <div>
                <label class="text-xs font-medium text-gray-600 mb-1.5 block">Tanggal Akhir</label>
                <input 
                    type="date" 
                    name="end_date" 
                    value="{{ request('end_date') }}"
                    class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all"
                >
            </div>
            <div>
                <label class="text-xs font-medium text-gray-600 mb-1.5 block">Produk</label>
                <select name="product_id" class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all">
                    <option value="">Semua Produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 sm:py-2.5 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all font-medium text-sm">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>
    
    <!-- Table/Cards -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
        @if($stockIns->count() > 0)
            <!-- Desktop Table View (hidden on mobile & tablet) -->
            <div class="hidden xl:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700 whitespace-nowrap">Tanggal</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700 whitespace-nowrap">Produk</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700 whitespace-nowrap">Jumlah</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700 whitespace-nowrap">Harga Beli</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700 whitespace-nowrap">Diinput Oleh</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700 whitespace-nowrap">Catatan</th>
                            <th class="text-center py-4 px-4 text-sm font-semibold text-gray-700 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockIns as $stockIn)
                        <tr class="border-t border-gray-100 hover:bg-amber-50/30 transition-colors">
                            <td class="py-3 px-4 text-sm font-medium text-gray-700 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                                    {{ $stockIn->date->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <p class="font-semibold text-gray-900 text-sm">{{ $stockIn->product->name }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">SKU: {{ $stockIn->product->sku }}</p>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-100 text-green-700 rounded-lg font-bold text-xs">
                                    <i data-lucide="arrow-down-to-line" class="w-3 h-3"></i>
                                    {{ $stockIn->quantity }} {{ $stockIn->product->unit }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-sm font-semibold text-gray-900 whitespace-nowrap">
                                Rp {{ number_format($stockIn->purchase_price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center text-amber-800 font-semibold text-xs">
                                        {{ strtoupper(substr($stockIn->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-gray-700">{{ $stockIn->user->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $stockIn->note }}">{{ $stockIn->note ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('stock-ins.edit', $stockIn) }}" class="inline-flex items-center justify-center w-8 h-8 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Edit">
                                        <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <form action="{{ route('stock-ins.destroy', $stockIn) }}" method="POST" class="inline-flex" onsubmit="return confirm('Yakin ingin menghapus stok masuk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Hapus">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile/Tablet Card View (hidden on desktop) -->
            <div class="xl:hidden divide-y divide-gray-100">
                @foreach($stockIns as $stockIn)
                <div class="p-3 sm:p-4 hover:bg-amber-50/30 transition-colors">
                    <!-- Header: Product & Date -->
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 text-sm sm:text-base truncate">{{ $stockIn->product->name }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">SKU: {{ $stockIn->product->sku }}</p>
                        </div>
                        <div class="text-right ml-2 shrink-0">
                            <div class="flex items-center gap-1 text-sm text-gray-600">
                                <i data-lucide="calendar" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
                                <span class="text-xs">{{ $stockIn->date->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quantity & Price -->
                    <div class="flex gap-2 mb-3 flex-wrap">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3 sm:py-1.5 bg-green-100 text-green-700 rounded-lg font-bold text-xs sm:text-sm">
                            <i data-lucide="arrow-down-to-line" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
                            {{ $stockIn->quantity }} {{ $stockIn->product->unit }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3 sm:py-1.5 bg-blue-100 text-blue-700 rounded-lg font-bold text-xs sm:text-sm">
                            <i data-lucide="coins" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
                            Rp {{ number_format($stockIn->purchase_price, 0, ',', '.') }}
                        </span>
                    </div>
                    
                    <!-- User Information -->
                    <div class="flex items-center gap-2 mb-2 bg-amber-50 px-2.5 py-2 rounded-lg">
                        <div class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-amber-100 flex items-center justify-center text-amber-800 font-semibold text-xs shrink-0">
                            {{ strtoupper(substr($stockIn->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-gray-500">Diinput oleh</p>
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $stockIn->user->name }}</p>
                        </div>
                    </div>
                    
                    @if($stockIn->note)
                    <p class="text-xs sm:text-sm text-gray-600 mb-3 bg-gray-50 px-2.5 py-2 rounded-lg">
                        <span class="font-medium">Catatan:</span> {{ $stockIn->note }}
                    </p>
                    @endif
                    
                    <!-- Actions -->
                    <div class="flex gap-2 pt-3 border-t border-gray-100">
                        <a href="{{ route('stock-ins.edit', $stockIn) }}" class="flex-1 inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 sm:py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all font-medium text-xs sm:text-sm">
                            <i data-lucide="edit-2" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('stock-ins.destroy', $stockIn) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus stok masuk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 sm:py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all font-medium text-xs sm:text-sm">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="p-6 border-t border-gray-100 bg-gray-50">
                {{ $stockIns->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="inbox" class="w-10 h-10 text-gray-400"></i>
                </div>
                <p class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Data</p>
                <p class="text-sm text-gray-500">Belum ada riwayat stok masuk yang tercatat.</p>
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
