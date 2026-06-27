<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WarkopPoint</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/logo_warkop_point.jpg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('assets/logo_warkop_point.jpg') }}">
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS v4.2 -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style type="text/tailwindcss">
        @layer base {
            * {
                font-family: 'Inter', sans-serif;
            }
        }
        
        @layer utilities {
            .gradient-coffee {
                background: linear-gradient(135deg, #6F4E37 0%, #8B6F47 50%, #C8A97E 100%);
            }
            
            .gradient-bg {
                background: linear-gradient(135deg, #6F4E37 0%, #C8A97E 100%);
            }
            
            .pattern-dots {
                background-image: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
                background-size: 20px 20px;
            }
            
            .left-section {
                background: linear-gradient(135deg, #6F4E37 0%, #8B6F47 50%, #C8A97E 100%);
                background-image: 
                    radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                    linear-gradient(135deg, #6F4E37 0%, #8B6F47 50%, #C8A97E 100%);
                background-size: 20px 20px, 100% 100%;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-white flex items-center justify-center p-4">
    <div class="w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex flex-col lg:flex-row">
            <!-- Left Section - Branding -->
            <div class="left-section lg:w-2/5 flex flex-col justify-center items-center p-6 lg:p-8 relative overflow-hidden min-h-[400px] lg:min-h-[600px]">
                <!-- Decorative Elements -->
                <div class="absolute top-10 left-10 w-16 h-16 bg-white/10 rounded-full blur-xl"></div>
                <div class="absolute bottom-20 right-10 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
                
                <div class="relative z-10 text-center lg:text-left max-w-sm">
                    <!-- Logo -->
                    <div class="flex justify-center lg:justify-start mb-6">
                        <div class="w-20 h-20 bg-white rounded-xl shadow-xl p-2 flex items-center justify-center">
                            <img src="{{ asset('assets/logo_warkop_point.jpg') }}" alt="WarkopPoint Logo" class="w-full h-full object-contain rounded-lg">
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <h1 class="text-2xl lg:text-3xl font-bold text-white mb-3">
                        Selamat Datang di<br>
                        <span class="text-amber-200">WarkopPoint</span>
                    </h1>
                    
                    <!-- Description -->
                    <p class="text-white/90 text-sm lg:text-base mb-6">
                        Sistem manajemen stok yang modern untuk UMKM Anda
                    </p>
                    
                    <!-- Features List -->
                    <div class="space-y-3 text-left">
                        <div class="flex items-center gap-2.5 text-white/90 text-sm">
                            <div class="w-8 h-8 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center shrink-0">
                                <i data-lucide="package" class="w-4 h-4"></i>
                            </div>
                            <span>Kelola stok produk dengan mudah</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-white/90 text-sm">
                            <div class="w-8 h-8 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center shrink-0">
                                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                            </div>
                            <span>Laporan lengkap dan real-time</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-white/90 text-sm">
                            <div class="w-8 h-8 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center shrink-0">
                                <i data-lucide="users" class="w-4 h-4"></i>
                            </div>
                            <span>Multi-user dengan akses berbeda</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Section - Login Form -->
            <div class="lg:w-3/5 flex items-center justify-center p-6 lg:p-8 bg-white min-h-[400px] lg:min-h-[600px]">
                <div class="w-full max-w-md">
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">Masuk ke Akun</h2>
                    <p class="text-gray-600 text-sm mb-6">Silakan masuk dengan kredensial Anda</p>
                
                <!-- Flash Messages -->
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-400 text-red-800 rounded-lg flex items-start gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 mt-0.5 shrink-0"></i>
                        <span class="text-xs">{{ session('error') }}</span>
                    </div>
                @endif
                
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-50 border-l-4 border-green-400 text-green-800 rounded-lg flex items-start gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-green-600 mt-0.5 shrink-0"></i>
                        <span class="text-xs">{{ session('success') }}</span>
                    </div>
                @endif
                
                <form action="{{ route('login') }}" method="POST" id="login-form">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Email
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2">
                                <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                            </div>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                value="{{ old('email') }}"
                                required
                                class="w-full pl-10 pr-3 py-2.5 text-sm border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all @error('email') @enderror"
                                placeholder="nama@email.com"
                            >
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2">
                                <i data-lucide="lock" class="w-4 h-4 text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                required
                                class="w-full pl-10 pr-3 py-2.5 text-sm border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-transparent transition-all @error('password') @enderror"
                                placeholder="••••••••"
                            >
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="mb-5">
                        <label class="flex items-center cursor-pointer group">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                class="w-4 h-4 text-amber-700 border-gray-300 rounded focus:ring-amber-600"
                            >
                            <span class="ml-2 text-xs text-gray-600 group-hover:text-gray-900">Ingat saya</span>
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        id="submit-btn"
                        class="w-full gradient-coffee text-white py-2.5 px-4 rounded-lg font-semibold hover:shadow-lg transform hover:scale-[1.01] transition-all focus:outline-none focus:ring-2 focus:ring-amber-600 focus:ring-offset-2 flex items-center justify-center gap-2"
                    >
                        <span id="btn-text" class="flex items-center justify-center gap-2 text-sm">
                            <span>Masuk</span>
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                        </span>
                        <span id="btn-loading" class="hidden items-center gap-2 text-sm">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses...</span>
                        </span>
                    </button>
                </form>
                
                <!-- Demo Credentials -->
                <div class="mt-5 p-4 bg-linear-to-br from-amber-50 to-orange-50 rounded-lg border border-amber-200">
                    <div class="flex items-center gap-2 mb-2">
                        <i data-lucide="info" class="w-4 h-4 text-amber-700"></i>
                        <p class="text-xs text-amber-900 font-semibold">Akun Demo</p>
                    </div>
                    <div class="text-xs text-gray-700 space-y-2">
                        <div class="flex items-start gap-2">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-amber-700 mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-amber-900">Owner:</strong> owner@warkoppoint.com / password
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <i data-lucide="user-check" class="w-3.5 h-3.5 text-amber-700 mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="text-amber-900">Staff:</strong> staff@warkoppoint.com / password
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <p class="text-center text-xs text-gray-500 mt-6">
                    &copy; 2026 WarkopPoint. Manajemen Stok UMKM.
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Loading state on form submit
        const form = document.getElementById('login-form');
        const submitBtn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        const btnLoading = document.getElementById('btn-loading');
        
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            btnText.classList.add('hidden');
            btnLoading.classList.remove('hidden');
        });
    </script>
</body>
</html>
