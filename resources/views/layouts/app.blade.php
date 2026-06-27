<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WarkopPoint') - Manajemen Stok</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/logo_warkop_point.jpg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('assets/logo_warkop_point.jpg') }}">
    
    <!-- Preload Tailwind CSS untuk mencegah FOUC -->
    <link rel="modulepreload" href="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4">
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS v4.2 -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Prevent FOUC -->
    <script>
        // Hide body until Tailwind is loaded
        document.documentElement.style.visibility = 'hidden';
        document.addEventListener('DOMContentLoaded', function() {
            // Small delay to ensure Tailwind is applied
            setTimeout(function() {
                document.documentElement.style.visibility = 'visible';
            }, 50);
        });
    </script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style type="text/tailwindcss">
        @layer base {
            * {
                font-family: 'Inter', sans-serif;
            }
            
            :root {
                --color-coffee: #6F4E37;
                --color-coffee-dark: #5a3e2c;
                --color-latte: #C8A97E;
                --color-cream: #FAF7F2;
                --color-bg: #F9FAFB;
            }
        }
        
        @layer utilities {
            .bg-coffee { background-color: var(--color-coffee); }
            .bg-coffee-dark { background-color: var(--color-coffee-dark); }
            .text-coffee { color: var(--color-coffee); }
            .border-coffee { border-color: var(--color-coffee); }
            
            .gradient-coffee {
                background: linear-gradient(135deg, #8B6F47 0%, #6F4E37 100%);
            }
            
            .gradient-primary {
                background: linear-gradient(135deg, #8B6F47 0%, #6F4E37 100%);
            }
            
            .gradient-card {
                background: linear-gradient(135deg, rgba(111, 78, 55, 0.1) 0%, rgba(200, 169, 126, 0.1) 100%);
            }
            
            .sidebar-link {
                @apply flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200;
            }
            
            .sidebar-link:hover {
                @apply bg-white/10 transform scale-105;
            }
            
            .sidebar-link.active {
                @apply bg-white/20 shadow-lg;
            }
        }
        
        /* Fix untuk button yang hilang di table - CRITICAL */
        table {
            table-layout: auto !important;
            width: 100% !important;
        }
        
        table td {
            vertical-align: middle !important;
        }
        
        table td:last-child {
            width: 200px !important;
            min-width: 200px !important;
        }
        
        table td > div {
            display: flex !important;
            flex-wrap: nowrap !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 0.5rem !important;
        }
        
        table button, 
        table a.inline-flex,
        table a.inline-block {
            display: inline-flex !important;
            flex-shrink: 0 !important;
            white-space: nowrap !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 36px !important;
            min-height: 36px !important;
            padding: 0.5rem !important;
            border-radius: 0.5rem !important;
            font-size: 0.875rem !important;
            line-height: 1.25rem !important;
            cursor: pointer !important;
            transition: all 0.2s !important;
            text-decoration: none !important;
        }
        
        table form {
            display: inline-flex !important;
            margin: 0 !important;
        }
        
        /* Profile Dropdown Animation */
        .profile-dropdown {
            opacity: 0;
            transform: translateY(-10px) scale(0.95);
            transition: all 0.2s ease-out;
            pointer-events: none;
        }
        
        .profile-dropdown.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar for desktop & tablet -->
        @auth
        <aside id="sidebar" class="hidden lg:flex lg:flex-col w-72 gradient-coffee text-white shadow-2xl">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center p-1.5 shrink-0">
                        <img src="{{ asset('assets/logo_warkop_point.jpg') }}" alt="Logo" class="w-full h-full object-contain rounded-lg">
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold">WarkopPoint</h1>
                        <p class="text-sm text-white/70">Manajemen Stok</p>
                    </div>
                </div>
            </div>
            
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                @if(auth()->user()->isOwner())
                    <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i data-lucide="package" class="w-5 h-5"></i>
                        <span class="font-medium">Produk</span>
                    </a>
                    <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i data-lucide="folder" class="w-5 h-5"></i>
                        <span class="font-medium">Kategori</span>
                    </a>
                @endif
                
                <a href="{{ route('stock-ins.index') }}" class="sidebar-link {{ request()->routeIs('stock-ins.*') ? 'active' : '' }}">
                    <i data-lucide="arrow-down-to-line" class="w-5 h-5"></i>
                    <span class="font-medium">Stok Masuk</span>
                </a>
                <a href="{{ route('stock-outs.index') }}" class="sidebar-link {{ request()->routeIs('stock-outs.*') ? 'active' : '' }}">
                    <i data-lucide="arrow-up-from-line" class="w-5 h-5"></i>
                    <span class="font-medium">Stok Keluar</span>
                </a>
                
                @if(auth()->user()->isOwner())
                    <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                        <span class="font-medium">Laporan</span>
                    </a>
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span class="font-medium">Manajemen User</span>
                    </a>
                @endif
            </nav>
            
            <div class="p-4 border-t border-white/10">
                <div class="px-4 py-3 bg-white/10 rounded-xl backdrop-blur-sm">
                    <p class="text-xs text-white/60 mb-1">Logged in as</p>
                    <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-white/70 mt-1">
                        <span class="inline-flex items-center px-2 py-1 rounded-md bg-white/20">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </p>
                </div>
            </div>
        </aside>
        @endauth
        
        <!-- Main content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            @auth
            <!-- Top navbar for mobile -->
            <header class="lg:hidden flex items-center justify-between px-4 py-3 gradient-coffee text-white shadow-lg">
                <button id="mobile-menu-btn" class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h1 class="text-lg font-bold">WarkopPoint</h1>
                @if(isset($lowStockCount) && $lowStockCount > 0)
                    <span class="px-2.5 py-1 text-xs font-semibold bg-red-500 rounded-full">{{ $lowStockCount }}</span>
                @else
                    <div class="w-8"></div>
                @endif
            </header>
            
            <!-- Top bar for desktop -->
            <header class="hidden lg:flex items-center justify-between px-8 py-5 bg-white shadow-sm border-b border-gray-100">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500 mt-1">@yield('page-subtitle', 'Selamat datang kembali!')</p>
                </div>
                <div class="flex items-center gap-4">
                    @if(isset($lowStockCount) && $lowStockCount > 0)
                        <div class="flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-600 rounded-xl border border-red-100">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                            <span class="font-semibold text-sm">{{ $lowStockCount }} Produk Stok Menipis</span>
                        </div>
                    @endif
                    
                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profile-btn" class="flex items-center gap-3 px-4 py-2.5 bg-linear-to-r from-amber-50 to-orange-50 hover:from-amber-100 hover:to-orange-100 rounded-xl transition-all border border-amber-200">
                            <div class="w-9 h-9 rounded-lg gradient-coffee flex items-center justify-center font-bold text-white text-sm shadow-md">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="text-left hidden xl:block">
                                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                            </div>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div id="profile-dropdown" class="profile-dropdown absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-100 py-2 z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->email ?? 'user@warkoppoint.com' }}</p>
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md bg-amber-100 text-amber-800">
                                        <i data-lucide="shield-check" class="w-3 h-3 mr-1"></i>
                                        {{ ucfirst(auth()->user()->role) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="py-2">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 hover:bg-red-50 transition-colors text-left">
                                        <i data-lucide="log-out" class="w-4 h-4 text-red-500"></i>
                                        <span class="text-sm text-red-600 font-medium">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            @endauth
            
            <!-- Page content -->
            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                <!-- Alert banner for low stock -->
                @if(auth()->check() && isset($lowStockCount) && $lowStockCount > 0)
                    <div class="mb-4 p-4 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 rounded">
                        <p class="font-semibold">Perhatian!</p>
                        <p>Ada <strong>{{ $lowStockCount }}</strong> produk dengan stok menipis atau habis.</p>
                    </div>
                @endif
                
                <!-- Flash messages -->
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-400 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-400 text-red-800 rounded">
                        {{ session('error') }}
                    </div>
                @endif
                
                @if(session('warning'))
                    <div class="mb-4 p-4 bg-orange-50 border-l-4 border-orange-400 text-orange-800 rounded">
                        {{ session('warning') }}
                    </div>
                @endif
                
                @if(session('info'))
                    <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-400 text-blue-800 rounded">
                        {{ session('info') }}
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Mobile drawer menu -->
    @auth
    <div id="mobile-drawer" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" id="drawer-overlay"></div>
        <aside class="absolute left-0 top-0 bottom-0 w-72 gradient-coffee text-white transform -translate-x-full transition-transform duration-300 shadow-2xl flex flex-col" id="drawer-content">
            <div class="p-6 border-b border-white/10 flex justify-between items-center shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center p-1 shrink-0">
                        <img src="{{ asset('assets/logo_warkop_point.jpg') }}" alt="Logo" class="w-full h-full object-contain rounded">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">WarkopPoint</h1>
                        <p class="text-xs text-white/70">Manajemen Stok</p>
                    </div>
                </div>
                <button id="close-drawer" class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <!-- User Profile in Mobile -->
            <div class="p-4 border-b border-white/10 shrink-0">
                <div class="flex items-center gap-3 px-3 py-3 bg-white/10 rounded-xl backdrop-blur-sm">
                    <div class="w-10 h-10 rounded-lg bg-white/30 flex items-center justify-center font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-white/70">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                </div>
            </div>
            
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto min-h-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                @if(auth()->user()->isOwner())
                    <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all {{ request()->routeIs('products.*') ? 'bg-white/20' : '' }}">
                        <i data-lucide="package" class="w-5 h-5"></i>
                        <span class="font-medium">Produk</span>
                    </a>
                    <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all {{ request()->routeIs('categories.*') ? 'bg-white/20' : '' }}">
                        <i data-lucide="folder" class="w-5 h-5"></i>
                        <span class="font-medium">Kategori</span>
                    </a>
                @endif
                
                <a href="{{ route('stock-ins.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all {{ request()->routeIs('stock-ins.*') ? 'bg-white/20' : '' }}">
                    <i data-lucide="arrow-down-to-line" class="w-5 h-5"></i>
                    <span class="font-medium">Stok Masuk</span>
                </a>
                <a href="{{ route('stock-outs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all {{ request()->routeIs('stock-outs.*') ? 'bg-white/20' : '' }}">
                    <i data-lucide="arrow-up-from-line" class="w-5 h-5"></i>
                    <span class="font-medium">Stok Keluar</span>
                </a>
                
                @if(auth()->user()->isOwner())
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all {{ request()->routeIs('reports.*') ? 'bg-white/20' : '' }}">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                        <span class="font-medium">Laporan</span>
                    </a>
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all {{ request()->routeIs('users.*') ? 'bg-white/20' : '' }}">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span class="font-medium">Manajemen User</span>
                    </a>
                @endif
            </nav>
            
            <div class="p-4 border-t border-white/10 shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-500/20 hover:bg-red-500/30 text-white rounded-xl transition-all font-medium border border-red-400/30">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>
    @endauth
    
    <script>
        // Initialize Lucide icons
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
        
        // Profile dropdown toggle
        const profileBtn = document.getElementById('profile-btn');
        const profileDropdown = document.getElementById('profile-dropdown');
        
        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profileDropdown.classList.toggle('show');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                    profileDropdown.classList.remove('show');
                }
            });
        }
        
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileDrawer = document.getElementById('mobile-drawer');
        const drawerContent = document.getElementById('drawer-content');
        const drawerOverlay = document.getElementById('drawer-overlay');
        const closeDrawer = document.getElementById('close-drawer');
        
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileDrawer.classList.remove('hidden');
                setTimeout(() => {
                    drawerContent.classList.remove('-translate-x-full');
                    // Reinitialize icons in drawer
                    lucide.createIcons();
                }, 10);
            });
        }
        
        if (closeDrawer) {
            closeDrawer.addEventListener('click', () => {
                drawerContent.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileDrawer.classList.add('hidden');
                }, 300);
            });
        }
        
        if (drawerOverlay) {
            drawerOverlay.addEventListener('click', () => {
                drawerContent.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileDrawer.classList.add('hidden');
                }, 300);
            });
        }
        
        // Auto-hide flash messages after 5 seconds (only in main content, exclude header notifications)
        setTimeout(() => {
            const main = document.querySelector('main');
            if (main) {
                const alerts = main.querySelectorAll('.mb-4.p-4[class*="border-l-4"]:not([class*="border-yellow-400"])');
                alerts.forEach(alert => {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }
        }, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>
