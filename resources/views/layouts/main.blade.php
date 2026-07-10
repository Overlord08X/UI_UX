<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labstore - Jual Beli Online</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Silence the Tailwind play CDN production warning in console
        const originalWarn = console.warn;
        console.warn = function(...args) {
            if (args[0] && typeof args[0] === 'string' && args[0].includes('cdn.tailwindcss.com should not be used in production')) {
                return;
            }
            originalWarn.apply(console, args);
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Hide scrollbar for category scroll */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-[#f3f4f5] text-gray-900 antialiased">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-extrabold text-emerald-500 tracking-tighter">Labstore</a>
                </div>
                
                <!-- Category -->
                <div class="hidden md:flex items-center">
                    <button class="text-gray-600 hover:bg-gray-100 hover:text-emerald-500 font-medium px-3 py-1.5 rounded-md transition flex items-center text-sm">
                        Kategori
                    </button>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 flex items-center max-w-4xl">
                    <div class="w-full relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-feather="search" class="h-4 w-4 text-gray-400"></i>
                        </div>
                        <input type="text" class="w-full bg-white border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition shadow-inner placeholder-gray-400" placeholder="Cari di Labstore...">
                    </div>
                </div>

                <!-- Right Side (Cart, Login) -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-500 hover:bg-gray-100 hover:text-emerald-500 rounded-full transition">
                        <i data-feather="shopping-cart" class="h-5 w-5"></i>
                        @if(count(session('cart', [])) > 0)
                        <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white">
                            {{ count(session('cart', [])) }}
                        </span>
                        @endif
                    </a>
                    
                    <div class="border-l border-gray-300 h-6 mx-2 hidden md:block"></div>

                    @auth
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('pesanan.history') }}" class="p-2 text-gray-500 hover:bg-gray-100 rounded-full transition hidden md:block" title="Pesanan Saya">
                                <i data-feather="bell" class="h-5 w-5"></i>
                            </a>
                            
                            <!-- Profile Dropdown -->
                            <div class="relative group cursor-pointer flex items-center space-x-2 ml-2">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=10b981&color=fff" alt="Profile" class="w-8 h-8 rounded-full border border-gray-200">
                                <span class="text-sm font-medium text-gray-700 hidden md:block max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                                
                                <div class="absolute right-0 top-10 mt-2 w-48 bg-white rounded-xl shadow-lg py-1 ring-1 ring-black ring-opacity-5 hidden group-hover:block transition-all border border-gray-100">
                                    <a href="{{ route('pesanan.history') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Pembelian</a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">Keluar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-sm font-bold text-emerald-500 border border-emerald-500 rounded-lg px-4 py-1.5 hover:bg-emerald-50 transition">Masuk</a>
                            <a href="{{ route('register') }}" class="text-sm font-bold text-white bg-emerald-500 rounded-lg px-4 py-1.5 hover:bg-emerald-600 transition hidden md:block">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
            
            <!-- Quick Links (Bawah Navbar) -->
            <div class="hidden md:flex items-center space-x-6 text-xs text-gray-600 pb-2">
                <a href="{{ route('produk.index') }}" class="hover:text-emerald-500">Semua Produk</a>
                <a href="{{ route('artikel.index') }}" class="hover:text-emerald-500">Blog / Artikel</a>
                <a href="{{ route('produk.index') }}" class="hover:text-emerald-500">Official Store</a>
                <a href="{{ route('produk.index') }}" class="hover:text-emerald-500">Promo Hari Ini</a>
            </div>
        </div>
    </header>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-2xl font-extrabold text-emerald-500 mb-4 tracking-tighter">Labstore</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Platform jual beli online terpercaya dengan jutaan produk berkualitas dan ulasan artikel yang mencerahkan harimu.</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 text-sm">Labstore</h4>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-emerald-500">Tentang Labstore</a></li>
                        <li><a href="#" class="hover:text-emerald-500">Karir</a></li>
                        <li><a href="{{ route('artikel.index') }}" class="hover:text-emerald-500">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 text-sm">Beli</h4>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-emerald-500">Tagihan & Top Up</a></li>
                        <li><a href="#" class="hover:text-emerald-500">Tukar Tambah</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4 text-sm">Bantuan dan Panduan</h4>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-emerald-500">Labstore Care</a></li>
                        <li><a href="#" class="hover:text-emerald-500">Syarat dan Ketentuan</a></li>
                        <li><a href="#" class="hover:text-emerald-500">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-200 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
                <p>&copy; {{ date('Y') }} Labstore. All rights reserved.</p>
                <div class="flex space-x-4 mt-4 md:mt-0 items-center">
                    <span class="font-semibold text-gray-700">Indonesia</span>
                </div>
            </div>
        </div>
    </footer>
    
    <script>
      feather.replace()
    </script>
</body>
</html>
