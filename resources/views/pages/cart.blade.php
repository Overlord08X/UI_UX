@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
    <h1 class="text-2xl font-extrabold text-gray-900 mb-6 tracking-tight">Keranjang Belanja</h1>
    
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center">
            <i data-feather="check-circle" class="w-5 h-5 mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) > 0)
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left: Cart Items -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-4">
                    <div class="flex items-center pb-4 border-b border-gray-100 mb-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" class="w-5 h-5 rounded text-emerald-500 focus:ring-emerald-500 border-gray-300" checked>
                            <span class="ml-3 font-semibold text-gray-800">Pilih Semua</span>
                        </label>
                        <button class="ml-auto text-emerald-500 font-semibold hover:text-emerald-600 text-sm">Hapus</button>
                    </div>

                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $subtotal = $item['price'] * $item['qty']; $total += $subtotal; @endphp
                        
                        <div class="mb-6 last:mb-0 pb-6 last:pb-0 border-b border-gray-100 last:border-0">
                            <!-- Store Header -->
                            <div class="flex items-center mb-4">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" class="w-5 h-5 rounded text-emerald-500 focus:ring-emerald-500 border-gray-300" checked>
                                    <span class="ml-3 font-bold text-gray-800 flex items-center">Labstore Official <i data-feather="check-circle" class="w-4 h-4 text-emerald-500 ml-1"></i></span>
                                </label>
                            </div>
                            
                            <!-- Product Detail -->
                            <div class="flex items-start ml-8">
                                <label class="flex items-start cursor-pointer pt-2">
                                    <input type="checkbox" class="w-5 h-5 rounded text-emerald-500 focus:ring-emerald-500 border-gray-300" checked>
                                </label>
                                <img src="{{ $item['image'] ?? asset('images/no-image.jpg') }}" class="w-20 h-20 rounded-lg object-cover ml-3 border border-gray-100">
                                <div class="ml-4 flex-1">
                                    <h3 class="text-base text-gray-800 line-clamp-2">{{ $item['name'] }}</h3>
                                    <p class="font-bold text-gray-900 mt-1">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                            
                            <!-- Product Action -->
                            <div class="flex items-center justify-end mt-2">
                                <button class="text-gray-400 hover:text-gray-600 mr-6"><i data-feather="heart" class="w-5 h-5"></i></button>
                                <button class="text-gray-400 hover:text-gray-600 mr-6"><i data-feather="trash-2" class="w-5 h-5"></i></button>
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button type="button" class="px-3 py-1 text-gray-400 hover:text-emerald-500 font-bold">-</button>
                                    <input type="text" value="{{ $item['qty'] }}" class="w-10 text-center border-none focus:ring-0 text-gray-800 p-0 text-sm font-medium" readonly>
                                    <button type="button" class="px-3 py-1 text-gray-400 hover:text-emerald-500 font-bold">+</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Right: Shopping Summary -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white border border-gray-200 rounded-xl p-5 sticky top-24 shadow-sm">
                    <h3 class="font-bold text-gray-900 mb-4">Ringkasan Belanja</h3>
                    
                    <div class="space-y-3 mb-4 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Total Harga ({{ count($cart) }} barang)</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Total Diskon Barang</span>
                            <span class="text-emerald-500">- Rp 0</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-100 pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-gray-900">Total Harga</span>
                            <span class="text-xl font-extrabold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('checkout') }}" class="w-full block text-center bg-emerald-500 text-white py-3 rounded-lg font-bold hover:bg-emerald-600 transition shadow-sm text-lg">
                        Beli ({{ count($cart) }})
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center max-w-2xl mx-auto flex flex-col items-center">
            <div class="w-48 h-48 mb-6 opacity-30 text-emerald-500 flex justify-center items-center">
                <i data-feather="shopping-bag" class="w-32 h-32"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Wah, keranjang belanjamu kosong</h2>
            <p class="text-gray-500 mb-8">Daripada dianggurin, mending isi dengan barang-barang impianmu. Yuk, cek produk rekomendasi Labstore!</p>
            <a href="{{ route('produk.index') }}" class="bg-emerald-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-emerald-600 shadow-sm transition">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection
