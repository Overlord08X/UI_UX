@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 flex flex-col md:flex-row gap-8">
    
    <!-- Sidebar User Menu -->
    <div class="w-full md:w-64 flex-shrink-0">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-gray-100">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=10b981&color=fff" alt="Profile" class="w-12 h-12 rounded-full border border-gray-200">
                <div>
                    <h3 class="font-bold text-gray-900">{{ auth()->user()->name }}</h3>
                    <p class="text-xs text-gray-500 flex items-center mt-1"><i data-feather="award" class="w-3 h-3 text-emerald-500 mr-1"></i> Member Silver</p>
                </div>
            </div>
            
            <ul class="space-y-1">
                <li>
                    <a href="#" class="flex items-center space-x-3 px-3 py-2 text-gray-600 hover:text-emerald-500 hover:bg-emerald-50 rounded-lg transition">
                        <i data-feather="user" class="w-5 h-5"></i>
                        <span class="text-sm font-medium">Profil Saya</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pesanan.history') }}" class="flex items-center space-x-3 px-3 py-2 text-emerald-600 bg-emerald-50 rounded-lg transition">
                        <i data-feather="shopping-bag" class="w-5 h-5"></i>
                        <span class="text-sm font-bold">Daftar Transaksi</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center space-x-3 px-3 py-2 text-gray-600 hover:text-emerald-500 hover:bg-emerald-50 rounded-lg transition">
                        <i data-feather="heart" class="w-5 h-5"></i>
                        <span class="text-sm font-medium">Wishlist</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center space-x-3 px-3 py-2 text-gray-600 hover:text-emerald-500 hover:bg-emerald-50 rounded-lg transition">
                        <i data-feather="settings" class="w-5 h-5"></i>
                        <span class="text-sm font-medium">Pengaturan</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1">
        <h1 class="text-2xl font-extrabold text-gray-900 mb-6 tracking-tight">Daftar Transaksi</h1>
        
        <!-- Filter Tabs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
            <div class="flex space-x-4 overflow-x-auto no-scrollbar">
                <button class="px-4 py-2 bg-emerald-50 text-emerald-600 border border-emerald-500 rounded-full text-sm font-bold whitespace-nowrap">Semua Transaksi</button>
                <button class="px-4 py-2 text-gray-600 border border-gray-300 rounded-full text-sm font-medium hover:bg-gray-50 whitespace-nowrap">Berlangsung</button>
                <button class="px-4 py-2 text-gray-600 border border-gray-300 rounded-full text-sm font-medium hover:bg-gray-50 whitespace-nowrap">Berhasil</button>
                <button class="px-4 py-2 text-gray-600 border border-gray-300 rounded-full text-sm font-medium hover:bg-gray-50 whitespace-nowrap">Tidak Berhasil</button>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                <i data-feather="check-circle" class="w-5 h-5 mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($pesanans->count() > 0)
            <div class="space-y-4">
                @foreach($pesanans as $pesanan)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <!-- Card Header -->
                        <div class="border-b border-gray-100 bg-gray-50 px-6 py-3 flex flex-wrap justify-between items-center gap-4">
                            <div class="flex items-center space-x-4 text-sm">
                                <span class="font-bold text-gray-900"><i data-feather="shopping-bag" class="inline w-4 h-4 mr-1 text-emerald-500"></i> Belanja</span>
                                <span class="text-gray-500">{{ $pesanan->created_at->format('d M Y') }}</span>
                                <span class="text-gray-300">|</span>
                                <span class="text-emerald-500 font-bold">{{ $pesanan->invoice_number }}</span>
                            </div>
                            <div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                    @if($pesanan->status == 'pending') bg-yellow-100 text-yellow-700 
                                    @elseif($pesanan->status == 'paid') bg-emerald-100 text-emerald-700 
                                    @elseif($pesanan->status == 'shipped') bg-blue-100 text-blue-700 
                                    @elseif($pesanan->status == 'completed') bg-gray-100 text-gray-700 
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ $pesanan->status }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6">
                            <div class="flex items-start">
                                <!-- Dummy Product Image for transaction -->
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex-shrink-0 flex items-center justify-center">
                                    <i data-feather="box" class="w-8 h-8 text-gray-400"></i>
                                </div>
                                
                                <div class="ml-4 flex-1">
                                    <h3 class="font-bold text-gray-900 text-base mb-1">Pesanan Labstore ({{ $pesanan->invoice_number }})</h3>
                                    <p class="text-sm text-gray-500 mb-2">Metode Pembayaran: {{ strtoupper(str_replace('_', ' ', $pesanan->payment_method)) }}</p>
                                    <p class="text-sm text-gray-500">{{ $pesanan->address }}</p>
                                </div>
                                
                                <div class="ml-4 border-l border-gray-100 pl-4 text-right flex-shrink-0">
                                    <p class="text-sm text-gray-500 mb-1">Total Belanja</p>
                                    <p class="font-bold text-gray-900 text-lg">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 flex justify-end gap-3">
                            <a href="#" class="px-6 py-2 border border-emerald-500 text-emerald-500 rounded-lg font-bold text-sm hover:bg-emerald-50 transition">Lihat Detail</a>
                            <a href="#" class="px-6 py-2 bg-emerald-500 text-white rounded-lg font-bold text-sm hover:bg-emerald-600 transition">Beli Lagi</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center flex flex-col items-center">
                <div class="w-48 h-48 mb-4 opacity-30 text-emerald-500 flex justify-center items-center">
                    <i data-feather="file-text" class="w-32 h-32"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Belum ada transaksi</h2>
                <p class="text-gray-500 mb-6">Yuk, mulai penuhi kebutuhanmu di Labstore!</p>
                <a href="{{ route('produk.index') }}" class="px-6 py-2.5 bg-emerald-500 text-white font-bold rounded-lg hover:bg-emerald-600 transition shadow-sm">Belanja Sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
