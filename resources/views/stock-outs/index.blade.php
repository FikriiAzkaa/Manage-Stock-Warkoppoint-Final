@extends('layouts.app')

@section('title', 'Riwayat Stok Keluar')
@section('page-title', 'Riwayat Stok Keluar')
@section('page-subtitle', 'Kelola dan monitor semua transaksi stok keluar')

@section('content')
<div class="space-y-6">
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Riwayat Stok Keluar</h2>
            <p class="text-sm text-gray-500 mt-1">Total {{ $stockOuts->total() }} transaksi</p>
        </div>
        <a href="{{ route('stock-outs.create') }}" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 gradient-coffee text-white rounded-xl hover:shadow-lg transition-all shadow-md font-medium text-sm sm:text-base whitespace-nowrap">
            <i data-lucide="plus-circle" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            <span>Tambah Stok Keluar</span>
        </a>
    </div>
    
    <!-- Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center gap-2 mb-4">
            <i data-lucide="filter" class="w-5 h-5 text-gray-600"></i>
            <h3 class="font-semibold text-gray-900">Filter Data</h3>
        </div>
        <form action="{{ route('stock-outs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div>
                <label for="start_date" class="text-xs font-medium text-gray-600 mb-1.5 block">Tanggal Mulai</label>
                <input 
                    type="date" 
                    id="start_date"
                    name="start_date" 
                    value="{{ request('start_date') }}"
                    class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                >
            </div>
            <div>
                <label for="end_date" class="text-xs font-medium text-gray-600 mb-1.5 block">Tanggal Akhir</label>
                <input 
                    type="date" 
                    id="end_date"
                    name="end_date" 
                    value="{{ request('end_date') }}"
                    class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                >
            </div>
            <div>
                <label for="product_id" class="text-xs font-medium text-gray-600 mb-1.5 block">Produk</label>
                <select id="product_id" name="product_id" class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all">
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
        @if($stockOuts->count() > 0)
            <!-- Desktop Table View (hidden on mobile & tablet) -->
            <div class="hidden xl:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-linear-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[100px]">Tanggal</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap">Produk</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[100px]">Jumlah</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[110px]">Alasan</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[140px]">Diinput Oleh</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 w-[180px]">Catatan</th>
                            <th class="text-center py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[90px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockOuts as $stockOut)
                        <tr class="border-t border-gray-100 hover:bg-amber-50/30 transition-colors">
                            <td class="py-2.5 px-3 text-xs font-medium text-gray-700 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-gray-400"></i>
                                    {{ $stockOut->date->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="py-2.5 px-3">
                                <p class="font-semibold text-gray-900 text-xs">{{ $stockOut->product->name }}</p>
                                <p class="text-[10px] text-gray-500 mt-0.5">SKU: {{ $stockOut->product->sku }}</p>
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-100 text-red-700 rounded-lg font-bold text-[10px]">
                                    <i data-lucide="arrow-up-from-line" class="w-3 h-3"></i>
                                    {{ $stockOut->quantity }} {{ $stockOut->product->unit }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                @php
                                    $reasons = [
                                        'sold' => ['Terjual', 'bg-green-100 text-green-800', 'shopping-cart'],
                                        'damaged' => ['Rusak', 'bg-red-100 text-red-800', 'alert-triangle'],
                                        'expired' => ['Kadaluarsa', 'bg-orange-100 text-orange-800', 'clock-x'],
                                        'other' => ['Lainnya', 'bg-gray-100 text-gray-800', 'more-horizontal'],
                                    ];
                                    $reason = $reasons[$stockOut->reason];
                                @endphp
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] {{ $reason[1] }} rounded-lg font-semibold">
                                    <i data-lucide="{{ $reason[2] }}" class="w-3 h-3"></i>
                                    {{ $reason[0] }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <div class="w-6 h-6 rounded-lg bg-amber-100 flex items-center justify-center text-amber-800 font-semibold text-[10px]">
                                        {{ strtoupper(substr($stockOut->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-xs text-gray-700">{{ $stockOut->user->name }}</span>
                                </div>
                            </td>
                            <td class="py-2.5 px-3 text-xs text-gray-600 truncate" title="{{ $stockOut->note }}">{{ $stockOut->note ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('stock-outs.edit', $stockOut) }}" class="inline-flex items-center justify-center w-7 h-7 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Edit">
                                        <i data-lucide="edit-2" class="w-3 h-3"></i>
                                    </a>
                                    <form action="{{ route('stock-outs.destroy', $stockOut) }}" method="POST" class="inline-flex" onsubmit="return confirm('Yakin ingin menghapus stok keluar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Hapus">
                                            <i data-lucide="trash-2" class="w-3 h-3"></i>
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
                @foreach($stockOuts as $stockOut)
                <div class="p-3 sm:p-4 hover:bg-amber-50/30 transition-colors">
                    <!-- Header: Product & Date -->
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 text-sm sm:text-base truncate">{{ $stockOut->product->name }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">SKU: {{ $stockOut->product->sku }}</p>
                        </div>
                        <div class="text-right ml-2 shrink-0">
                            <div class="flex items-center gap-1 text-sm text-gray-600">
                                <i data-lucide="calendar" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
                                <span class="text-xs">{{ $stockOut->date->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quantity & Reason -->
                    <div class="flex gap-2 mb-3 flex-wrap">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3 sm:py-1.5 bg-red-100 text-red-700 rounded-lg font-bold text-xs sm:text-sm">
                            <i data-lucide="arrow-up-from-line" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
                            {{ $stockOut->quantity }} {{ $stockOut->product->unit }}
                        </span>
                        @php
                            $reasons = [
                                'sold' => ['Terjual', 'bg-green-100 text-green-800', 'shopping-cart'],
                                'damaged' => ['Rusak', 'bg-red-100 text-red-800', 'alert-triangle'],
                                'expired' => ['Kadaluarsa', 'bg-orange-100 text-orange-800', 'clock-x'],
                                'other' => ['Lainnya', 'bg-gray-100 text-gray-800', 'more-horizontal'],
                            ];
                            $reason = $reasons[$stockOut->reason];
                        @endphp
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 sm:px-3 sm:py-1.5 text-xs sm:text-sm {{ $reason[1] }} rounded-lg font-semibold">
                            <i data-lucide="{{ $reason[2] }}" class="w-3 h-3 sm:w-3.5 sm:h-3.5"></i>
                            {{ $reason[0] }}
                        </span>
                    </div>
                    
                    <!-- User Information -->
                    <div class="flex items-center gap-2 mb-2 bg-amber-50 px-2.5 py-2 rounded-lg">
                        <div class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-amber-100 flex items-center justify-center text-amber-800 font-semibold text-xs shrink-0">
                            {{ strtoupper(substr($stockOut->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-gray-500">Diinput oleh</p>
                            <p class="text-sm font-medium text-gray-700 truncate">{{ $stockOut->user->name }}</p>
                        </div>
                    </div>
                    
                    @if($stockOut->note)
                    <p class="text-xs sm:text-sm text-gray-600 mb-3 bg-gray-50 px-2.5 py-2 rounded-lg">
                        <span class="font-medium">Catatan:</span> {{ $stockOut->note }}
                    </p>
                    @endif
                    
                    <!-- Actions -->
                    <div class="flex gap-2 pt-3 border-t border-gray-100">
                        <a href="{{ route('stock-outs.edit', $stockOut) }}" class="flex-1 inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 sm:py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all font-medium text-xs sm:text-sm">
                            <i data-lucide="edit-2" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('stock-outs.destroy', $stockOut) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus stok keluar ini?')">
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
                {{ $stockOuts->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="inbox" class="w-10 h-10 text-gray-400"></i>
                </div>
                <p class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Data</p>
                <p class="text-sm text-gray-500">Belum ada riwayat stok keluar yang tercatat.</p>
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
