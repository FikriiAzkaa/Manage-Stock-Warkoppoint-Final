@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<div class="space-y-6">
    <!-- Header & Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <h2 class="text-xl sm:text-2xl font-bold text-coffee">Daftar User</h2>
        <a href="{{ route('users.register') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 bg-coffee text-white rounded-lg hover:bg-coffee-dark text-sm font-medium">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah User</span>
        </a>
    </div>
    
    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        @if($users->count() > 0)
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-linear-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[180px]">Nama</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[200px]">Email</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[100px]">Role</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[100px]">Status</th>
                            <th class="text-left py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[100px]">Terdaftar</th>
                            <th class="text-center py-3 px-3 text-xs font-semibold text-gray-700 whitespace-nowrap w-[90px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-t border-gray-100 hover:bg-amber-50/30 transition-colors">
                            <td class="py-2.5 px-3 font-semibold text-xs text-gray-900">{{ $user->name }}</td>
                            <td class="py-2.5 px-3 text-xs text-gray-600">{{ $user->email }}</td>
                            <td class="py-2.5 px-3">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] {{ $user->role == 'owner' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }} rounded-lg font-semibold">
                                    <i data-lucide="{{ $user->role == 'owner' ? 'crown' : 'user' }}" class="w-3 h-3"></i>
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-lg font-semibold">
                                    <i data-lucide="{{ $user->is_active ? 'check-circle' : 'x-circle' }}" class="w-3 h-3"></i>
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-xs text-gray-600">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center justify-center w-7 h-7 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Edit">
                                        <i data-lucide="edit-2" class="w-3 h-3"></i>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline-flex" onsubmit="return confirm('Yakin ingin menonaktifkan user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all shadow-sm hover:shadow-md" title="Nonaktifkan">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden divide-y divide-gray-100">
                @foreach($users as $user)
                <div class="p-3 hover:bg-amber-50/30 transition-colors">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-900 text-sm">{{ $user->name }}</h3>
                            <p class="text-xs text-gray-600 mt-0.5">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-1.5 mb-2">
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs {{ $user->role == 'owner' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }} rounded-md font-medium">
                            <i data-lucide="{{ $user->role == 'owner' ? 'crown' : 'user' }}" class="w-3 h-3"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-md font-medium">
                            <i data-lucide="{{ $user->is_active ? 'check-circle' : 'x-circle' }}" class="w-3 h-3"></i>
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded-md font-medium">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            {{ $user->created_at->format('d/m/Y') }}
                        </span>
                    </div>

                    <div class="flex gap-1.5">
                        <a href="{{ route('users.edit', $user) }}" class="flex-1 inline-flex items-center justify-center gap-1 px-2 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition-all shadow-sm text-xs font-medium">
                            <i data-lucide="edit-2" class="w-3 h-3"></i>
                            <span>Edit</span>
                        </a>
                        @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menonaktifkan user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-2 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-md transition-all shadow-sm text-xs font-medium">
                                    <i data-lucide="user-x" class="w-3 h-3"></i>
                                    <span>Nonaktifkan</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="p-3 sm:p-6 border-t border-gray-100 bg-gray-50">
                {{ $users->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <p>Belum ada user.</p>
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
