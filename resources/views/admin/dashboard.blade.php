@extends('layouts.main')

@section('content')
<div class="flex min-h-screen bg-[#f3f4f5]">
    <!-- Sidebar -->
    <div class="w-64 bg-white border-r border-gray-200 flex flex-col shrink-0">
        <div class="p-6 text-xl font-extrabold text-emerald-500 border-b border-gray-100 flex items-center">
            <i data-feather="settings" class="w-5 h-5 mr-2"></i> Labstore Admin
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium {{ Route::is('admin.dashboard') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                <i data-feather="grid" class="w-4 h-4 mr-3"></i> Dashboard
            </a>
            <a href="{{ route('admin.produk.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium {{ Route::is('admin.produk.*') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                <i data-feather="box" class="w-4 h-4 mr-3"></i> Kelola Produk
            </a>
            <a href="{{ route('admin.transaksi.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium {{ Route::is('admin.transaksi.*') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                <i data-feather="shopping-bag" class="w-4 h-4 mr-3"></i> Kelola Transaksi
            </a>
            <a href="{{ route('admin.pengguna.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium {{ Route::is('admin.pengguna.*') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                <i data-feather="users" class="w-4 h-4 mr-3"></i> Kelola Pengguna
            </a>
            <a href="{{ route('admin.artikel.manage') }}" target="_blank" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50">
                <i data-feather="edit-3" class="w-4 h-4 mr-3"></i> Kelola Artikel (WP) &rarr;
            </a>
            <a href="{{ route('admin.settings') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium {{ Route::is('admin.settings') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                <i data-feather="sliders" class="w-4 h-4 mr-3"></i> Pengaturan
            </a>
            
            <div class="border-t border-gray-100 my-4"></div>
            
            <a href="{{ route('home') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">
                <i data-feather="log-out" class="w-4 h-4 mr-3"></i> Kembali ke Web
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-gray-200 h-16 flex items-center px-8 justify-between shrink-0">
            <h1 class="text-lg font-bold text-gray-800">@yield('header', 'Dashboard')</h1>
            <div class="flex items-center space-x-3">
                <span class="text-xs text-gray-500 font-semibold">Administrator</span>
                <img src="https://ui-avatars.com/api/?name=Admin&background=10b981&color=fff" class="w-8 h-8 rounded-full" alt="Admin Avatar">
            </div>
        </header>
        
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-8">
            @yield('admin_content')
        </main>
    </div>
</div>
@endsection
