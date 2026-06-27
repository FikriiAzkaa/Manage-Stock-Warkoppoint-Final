@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Product Info Card -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-coffee mb-2">{{ $product->name }}</h2>
                <p class="text-sm text-gray-600">SKU: {{ $product->sku }}</p>
                <p class="text-sm text-gray-600">Kategori: {{ $product->category->name }}</p>
            </div>
            <a href="{{ route('products.edit', $product) }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                Edit Produk
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-600 mb-1">Stok Saat Ini</p>
                <p class="text-2xl font-bold {{ $product->isLowStock() ? 'text-red-600' : 'text-green-600' }}">
                    {{ $product->current_stock }} {{ $product->unit }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Minimal Stok</p>
                <p class="text-2xl font-bold text-gray-900">{{ $product->min_stock }} {{ $product->unit }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Status</p>
                <div class="mt-1">
                    @if($product->current_stock == 0)
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full">Habis</span>
                    @elseif($product->isLowStock())
                        <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full">Menipis</span>
                    @else
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full">Tersedia</span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t">
            <div>
                <p class="text-sm text-gray-600 mb-1">Harga Beli</p>
                <p class="text-xl font-semibold">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Harga Jual</p>
                <p class="text-xl font-semibold">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</p>
            </div>
        </div>
        
        @if($product->description)
        <div class="mt-6 pt-6 border-t">
            <p class="text-sm text-gray-600 mb-2">Deskripsi</p>
            <p class="text-gray-800">{{ $product->description }}</p>
        </div>
        @endif
    </div>
    
    <!-- Transaction History -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-coffee mb-4">Riwayat Transaksi</h3>
        
        @if($product->stockIns->count() > 0 || $product->stockOuts->count() > 0)
            <div class="space-y-2">
                @foreach($product->stockIns->merge($product->stockOuts)->sortByDesc('date') as $transaction)
                    <div class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50">
                        <div>
                            <p class="font-medium">
                                @if($transaction instanceof \App\Models\StockIn)
                                    📥 Stok Masuk
                                @else
                                    📤 Stok Keluar
                                @endif
                            </p>
                            <p class="text-sm text-gray-600">{{ $transaction->date->format('d/m/Y') }} • {{ $transaction->user->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold {{ $transaction instanceof \App\Models\StockIn ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction instanceof \App\Models\StockIn ? '+' : '-' }}{{ $transaction->quantity }} {{ $product->unit }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center py-8 text-gray-500">Belum ada riwayat transaksi</p>
        @endif
    </div>
</div>
@endsection
