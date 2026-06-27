@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-coffee">Laporan</h2>
        <p class="text-sm text-gray-600 mt-1">Pilih jenis laporan yang ingin Anda lihat</p>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
        <!-- Stock Report -->
        <a href="{{ route('reports.stock') }}" class="block bg-white rounded-xl shadow-md p-5 sm:p-6 hover:shadow-lg transition-all hover:scale-[1.02] border border-gray-100">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="package" class="w-5 h-5 text-coffee"></i>
                        <h3 class="text-base sm:text-xl font-semibold text-coffee">Laporan Stok</h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-3 sm:mb-4">Lihat laporan stok saat ini untuk semua produk</p>
                    <div class="inline-flex items-center gap-1 text-xs sm:text-sm text-coffee font-medium">
                        <span>Lihat Laporan</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl ml-3">📦</div>
            </div>
        </a>
        
        <!-- Transaction Report -->
        <a href="{{ route('reports.transactions') }}" class="block bg-white rounded-xl shadow-md p-5 sm:p-6 hover:shadow-lg transition-all hover:scale-[1.02] border border-gray-100">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="trending-up" class="w-5 h-5 text-coffee"></i>
                        <h3 class="text-base sm:text-xl font-semibold text-coffee">Laporan Transaksi</h3>
                    </div>
                    <p class="text-sm text-gray-600 mb-3 sm:mb-4">Lihat riwayat transaksi stok masuk dan keluar</p>
                    <div class="inline-flex items-center gap-1 text-xs sm:text-sm text-coffee font-medium">
                        <span>Lihat Laporan</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                    </div>
                </div>
                <div class="text-3xl sm:text-4xl ml-3">📊</div>
            </div>
        </a>
    </div>
    
    <!-- Info Box -->
    <div class="bg-blue-50 border-l-4 border-blue-400 p-3 sm:p-4 rounded">
        <div class="flex items-start gap-2">
            <i data-lucide="info" class="w-5 h-5 text-blue-600 mt-0.5 shrink-0"></i>
            <p class="text-sm sm:text-base text-blue-800">
                <strong>💡 Tips:</strong> Anda dapat mengekspor laporan ke format PDF untuk memudahkan analisis dan dokumentasi.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    lucide.createIcons();
</script>
@endpush
@endsection
