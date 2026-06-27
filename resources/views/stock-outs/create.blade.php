@extends('layouts.app')

@section('title', 'Stok Keluar')
@section('page-title', 'Stok Keluar')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-coffee mb-4">Tambah Stok Keluar</h3>
        
        <form action="{{ route('stock-outs.store') }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                <!-- Product -->
                <div>
                    <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Produk <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="product_id" 
                        id="product_id" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-coffee focus:border-transparent @error('product_id') @enderror"
                        onchange="updateMaxStock()"
                    >
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-stock="{{ $product->current_stock }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} ({{ $product->sku }}) - Stok: {{ $product->current_stock }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="quantity" 
                        id="quantity" 
                        value="{{ old('quantity') }}"
                        required
                        min="1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-coffee focus:border-transparent @error('quantity') @enderror"
                        placeholder="0"
                    >
                    <p id="stock-info" class="mt-1 text-sm text-gray-600"></p>
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Reason -->
                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">
                        Alasan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="reason" 
                        id="reason" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-coffee focus:border-transparent @error('reason') @enderror"
                    >
                        <option value="">Pilih Alasan</option>
                        <option value="sold" {{ old('reason') == 'sold' ? 'selected' : '' }}>Terjual</option>
                        <option value="damaged" {{ old('reason') == 'damaged' ? 'selected' : '' }}>Rusak</option>
                        <option value="expired" {{ old('reason') == 'expired' ? 'selected' : '' }}>Kadaluarsa</option>
                        <option value="other" {{ old('reason') == 'other' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Date -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        name="date" 
                        id="date" 
                        value="{{ old('date', date('Y-m-d')) }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-coffee focus:border-transparent @error('date') @enderror"
                    >
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Note -->
                <div>
                    <label for="note" class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan
                    </label>
                    <textarea 
                        name="note" 
                        id="note" 
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-coffee focus:border-transparent @error('note') @enderror"
                        placeholder="Catatan tambahan (optional)"
                    >{{ old('note') }}</textarea>
                    @error('note')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Buttons -->
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('stock-outs.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateMaxStock() {
        const productSelect = document.getElementById('product_id');
        const quantityInput = document.getElementById('quantity');
        const stockInfo = document.getElementById('stock-info');
        
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const currentStock = selectedOption.getAttribute('data-stock');
        
        if (currentStock) {
            quantityInput.setAttribute('max', currentStock);
            stockInfo.textContent = `Stok tersedia: ${currentStock}`;
        } else {
            quantityInput.removeAttribute('max');
            stockInfo.textContent = '';
        }
    }
    
    // Initialize on page load
    updateMaxStock();
</script>
@endpush
@endsection
