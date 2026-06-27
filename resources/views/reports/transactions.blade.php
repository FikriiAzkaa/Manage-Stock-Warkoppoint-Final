@extends('layouts.app')

@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Transaksi')

@section('content')
<div class="space-y-6">
    <!-- Header & Export -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors text-gray-700 hover:text-gray-900">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <h2 class="text-xl sm:text-2xl font-bold text-coffee">Laporan Transaksi</h2>
        </div>
        <a href="{{ route('reports.export-transactions-pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md hover:shadow-lg text-sm font-medium">
            <i data-lucide="file-text" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            <span class="font-semibold">Export PDF</span>
        </a>
    </div>
    
    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <div class="flex items-center gap-2 mb-3">
            <i data-lucide="calendar-range" class="w-4 h-4 text-gray-600"></i>
            <h3 class="font-semibold text-gray-900 text-sm">Periode Laporan</h3>
        </div>
        <form action="{{ route('reports.transactions') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <div>
                <label class="text-xs font-medium text-gray-600 mb-1 block">Tanggal Mulai</label>
                <input 
                    type="date" 
                    name="start_date" 
                    value="{{ $startDate }}"
                    class="w-full px-3 sm:px-4 py-2 border-2 border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent"
                >
            </div>
            <div>
                <label class="text-xs font-medium text-gray-600 mb-1 block">Tanggal Akhir</label>
                <input 
                    type="date" 
                    name="end_date" 
                    value="{{ $endDate }}"
                    class="w-full px-3 sm:px-4 py-2 border-2 border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent"
                >
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-coffee text-white rounded-lg hover:bg-coffee-dark text-sm font-medium">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>
    
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
        <div class="bg-green-50 rounded-xl p-4 sm:p-6">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="arrow-down-to-line" class="w-4 h-4 sm:w-5 sm:h-5 text-green-600"></i>
                <h3 class="text-xs sm:text-sm text-green-600 font-medium">Total Stok Masuk</h3>
            </div>
            <p class="text-2xl sm:text-3xl font-bold text-green-700">{{ $stockIns->sum('quantity') }}</p>
            <p class="text-xs sm:text-sm text-green-600 mt-1">{{ $stockIns->count() }} transaksi</p>
        </div>
        <div class="bg-red-50 rounded-xl p-4 sm:p-6">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="arrow-up-from-line" class="w-4 h-4 sm:w-5 sm:h-5 text-red-600"></i>
                <h3 class="text-xs sm:text-sm text-red-600 font-medium">Total Stok Keluar</h3>
            </div>
            <p class="text-2xl sm:text-3xl font-bold text-red-700">{{ $stockOuts->sum('quantity') }}</p>
            <p class="text-xs sm:text-sm text-red-600 mt-1">{{ $stockOuts->count() }} transaksi</p>
        </div>
    </div>
    
    <!-- Stock In Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-4 sm:p-6 border-b bg-green-50">
            <div class="flex items-center gap-2">
                <i data-lucide="arrow-down-to-line" class="w-4 h-4 sm:w-5 sm:h-5 text-green-600"></i>
                <h3 class="text-base sm:text-lg font-semibold text-coffee">Stok Masuk</h3>
            </div>
        </div>
        @if($stockIns->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-linear-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Tanggal</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Produk</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Jumlah</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Harga Beli</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockIns as $stockIn)
                        <tr class="border-t border-gray-100 hover:bg-green-50/30 transition-colors">
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $stockIn->date->format('d/m/Y') }}</td>
                            <td class="py-4 px-4 text-sm font-medium">{{ $stockIn->product->name }}</td>
                            <td class="py-4 px-4 font-semibold text-green-600">+{{ $stockIn->quantity }}</td>
                            <td class="py-4 px-4 text-sm">Rp {{ number_format($stockIn->purchase_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-4 text-sm">{{ $stockIn->user->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($stockIns as $stockIn)
                <div class="p-3 hover:bg-green-50/30 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 text-sm">{{ $stockIn->product->name }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $stockIn->date->format('d/m/Y') }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-md font-bold text-xs ml-2">
                            <i data-lucide="plus" class="w-3 h-3"></i>
                            {{ $stockIn->quantity }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2">
                        <div>
                            <p class="text-xs text-gray-500">Harga Beli</p>
                            <p class="font-semibold text-sm text-gray-900">Rp {{ number_format($stockIn->purchase_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Diinput oleh</p>
                            <p class="font-medium text-sm text-gray-900">{{ $stockIn->user->name }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i data-lucide="inbox" class="w-6 h-6 text-gray-400"></i>
                </div>
                <p class="text-sm">Tidak ada transaksi stok masuk</p>
            </div>
        @endif
    </div>
    
    <!-- Stock Out Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-4 sm:p-6 border-b bg-red-50">
            <div class="flex items-center gap-2">
                <i data-lucide="arrow-up-from-line" class="w-4 h-4 sm:w-5 sm:h-5 text-red-600"></i>
                <h3 class="text-base sm:text-lg font-semibold text-coffee">Stok Keluar</h3>
            </div>
        </div>
        @if($stockOuts->count() > 0)
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-linear-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Tanggal</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Produk</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Jumlah</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">Alasan</th>
                            <th class="text-left py-4 px-4 text-sm font-semibold text-gray-700">User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockOuts as $stockOut)
                        <tr class="border-t border-gray-100 hover:bg-red-50/30 transition-colors">
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $stockOut->date->format('d/m/Y') }}</td>
                            <td class="py-4 px-4 text-sm font-medium">{{ $stockOut->product->name }}</td>
                            <td class="py-4 px-4 font-semibold text-red-600">-{{ $stockOut->quantity }}</td>
                            <td class="py-4 px-4 text-sm">
                                @php
                                    $reasons = [
                                        'sold' => ['Terjual', 'bg-green-100 text-green-800'],
                                        'damaged' => ['Rusak', 'bg-red-100 text-red-800'],
                                        'expired' => ['Kadaluarsa', 'bg-orange-100 text-orange-800'],
                                        'other' => ['Lainnya', 'bg-gray-100 text-gray-800'],
                                    ];
                                    $reason = $reasons[$stockOut->reason];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 text-xs {{ $reason[1] }} rounded-lg font-medium">
                                    {{ $reason[0] }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-sm">{{ $stockOut->user->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($stockOuts as $stockOut)
                <div class="p-3 hover:bg-red-50/30 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900 text-sm">{{ $stockOut->product->name }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $stockOut->date->format('d/m/Y') }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 rounded-md font-bold text-xs ml-2">
                            <i data-lucide="minus" class="w-3 h-3"></i>
                            {{ $stockOut->quantity }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between bg-gray-50 rounded-lg p-2">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Alasan</p>
                            @php
                                $reasons = [
                                    'sold' => ['Terjual', 'bg-green-100 text-green-800'],
                                    'damaged' => ['Rusak', 'bg-red-100 text-red-800'],
                                    'expired' => ['Kadaluarsa', 'bg-orange-100 text-orange-800'],
                                    'other' => ['Lainnya', 'bg-gray-100 text-gray-800'],
                                ];
                                $reason = $reasons[$stockOut->reason];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 text-xs {{ $reason[1] }} rounded-md font-medium">
                                {{ $reason[0] }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500">Diinput oleh</p>
                            <p class="font-medium text-sm text-gray-900">{{ $stockOut->user->name }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i data-lucide="inbox" class="w-6 h-6 text-gray-400"></i>
                </div>
                <p class="text-sm">Tidak ada transaksi stok keluar</p>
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
