@extends('layouts.app')

@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="space-y-6">
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <h2 class="text-xl sm:text-2xl font-bold text-coffee">Daftar Kategori</h2>
        <a href="{{ route('categories.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 bg-coffee text-white rounded-lg hover:bg-coffee-dark transition-colors text-sm font-medium">
            <i data-lucide="plus-circle" class="w-4 h-4"></i>
            <span>Tambah Kategori</span>
        </a>
    </div>
    
    <!-- Categories Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        @if($categories->count() > 0)
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-linear-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[200px]">Nama Kategori</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700">Deskripsi</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[130px]">Jumlah Produk</th>
                            <th class="text-center py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[90px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr class="border-t border-gray-100 hover:bg-amber-50/30 transition-colors">
                            <td class="py-2.5 px-3 font-semibold text-xs text-gray-900">{{ $category->name }}</td>
                            <td class="py-2.5 px-3 text-xs text-gray-600">
                                {{ Str::limit($category->description ?? '-', 50) }}
                            </td>
                            <td class="py-2.5 px-3 text-xs">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-100 text-amber-800 rounded-lg font-semibold text-[10px]">
                                    <i data-lucide="package" class="w-3 h-3"></i>
                                    {{ $category->products_count }} produk
                                </span>
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('categories.edit', $category) }}" class="inline-flex items-center justify-center w-7 h-7 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Edit">
                                        <i data-lucide="edit-2" class="w-3 h-3"></i>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline-flex" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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

            <!-- Mobile Card View -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($categories as $category)
                <div class="p-3 hover:bg-amber-50/30 transition-colors">
                    <div class="mb-2">
                        <h3 class="font-bold text-gray-900 text-sm mb-0.5">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-600">{{ Str::limit($category->description ?? '-', 60) }}</p>
                    </div>
                    
                    <div class="mb-2">
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-amber-100 text-amber-800 rounded-md font-medium text-xs">
                            <i data-lucide="package" class="w-3 h-3"></i>
                            {{ $category->products_count }} produk
                        </span>
                    </div>

                    <div class="flex gap-1.5">
                        <a href="{{ route('categories.edit', $category) }}" class="flex-1 inline-flex items-center justify-center gap-1 px-2 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition-all shadow-sm text-xs font-medium">
                            <i data-lucide="edit-2" class="w-3 h-3"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-2 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-md transition-all shadow-sm text-xs font-medium">
                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="p-3 sm:p-6 border-t border-gray-100 bg-gray-50">
                {{ $categories->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <p>Belum ada kategori.</p>
                <a href="{{ route('categories.create') }}" class="inline-block mt-4 text-coffee hover:underline">
                    Tambah kategori pertama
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
