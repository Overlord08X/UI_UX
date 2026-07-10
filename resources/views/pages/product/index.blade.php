@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
    <!-- Breadcrumbs -->
    <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="hover:text-emerald-500">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <i data-feather="chevron-right" class="w-4 h-4 text-gray-400 mx-1"></i>
                    <span class="text-gray-700 font-medium">Katalog Produk</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar Filter (Desktop) -->
        <div class="hidden md:block w-64 flex-shrink-0">
            <div class="bg-white border border-gray-200 rounded-xl p-4 sticky top-24 shadow-sm">
                <h3 class="font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100">Filter</h3>
                
                <div class="mb-6">
                    <h4 class="font-semibold text-sm text-gray-800 mb-3">Kategori</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-emerald-500 flex justify-between"><span>Elektronik</span> <span class="text-gray-400">(42)</span></a></li>
                        <li><a href="#" class="hover:text-emerald-500 flex justify-between"><span>Handphone & Tablet</span> <span class="text-gray-400">(15)</span></a></li>
                        <li><a href="#" class="hover:text-emerald-500 flex justify-between"><span>Komputer & Laptop</span> <span class="text-gray-400">(8)</span></a></li>
                        <li><a href="#" class="hover:text-emerald-500 flex justify-between"><span>Kamera</span> <span class="text-gray-400">(3)</span></a></li>
                    </ul>
                </div>

                <div class="mb-6">
                    <h4 class="font-semibold text-sm text-gray-800 mb-3">Harga</h4>
                    <div class="space-y-3">
                        <div class="flex items-center border border-gray-300 rounded-lg bg-gray-50 px-2 py-1.5">
                            <span class="text-xs text-gray-500 mr-2">Rp</span>
                            <input type="number" placeholder="Harga Minimum" class="w-full bg-transparent border-none focus:ring-0 text-sm p-0 text-gray-700">
                        </div>
                        <div class="flex items-center border border-gray-300 rounded-lg bg-gray-50 px-2 py-1.5">
                            <span class="text-xs text-gray-500 mr-2">Rp</span>
                            <input type="number" placeholder="Harga Maksimum" class="w-full bg-transparent border-none focus:ring-0 text-sm p-0 text-gray-700">
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-sm text-gray-800 mb-3">Kondisi</h4>
                    <div class="space-y-2 text-sm text-gray-600">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" class="rounded text-emerald-500 focus:ring-emerald-500">
                            <span>Baru</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" class="rounded text-emerald-500 focus:ring-emerald-500">
                            <span>Pernah Dipakai</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product List -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-xl font-bold text-gray-900">
                    Semua Produk
                </h1>
                
                <form action="{{ route('produk.index') }}" method="GET" class="flex max-w-sm">
                    <div class="relative w-full">
                        <input type="text" name="search" placeholder="Cari di sini..." class="w-full rounded-lg border-gray-300 focus:ring-emerald-500 focus:border-emerald-500 text-sm pl-4 pr-10 shadow-sm" value="{{ request('search') }}">
                        <button type="submit" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-emerald-500">
                            <i data-feather="search" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($products as $product)
                <a href="{{ route('produk.show', $product->slug) }}" class="bg-white rounded-xl flex flex-col shadow-sm border border-gray-200 hover:shadow-lg transition transform hover:-translate-y-1 overflow-hidden group">
                    <div class="w-full pt-[100%] relative bg-gray-100">
                        <img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover">
                    </div>
                    <div class="p-3 flex flex-col flex-grow">
                        <h3 class="text-sm text-gray-700 line-clamp-2 leading-tight group-hover:text-emerald-600 transition">{{ $product->name }}</h3>
                        <p class="text-base font-bold text-gray-900 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        
                        @if($product->stock > 0)
                            <div class="flex items-center mt-1 space-x-1">
                                <span class="bg-red-100 text-red-600 text-[10px] font-bold px-1 rounded">10%</span>
                                <span class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price * 1.1, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        
                        <div class="mt-auto pt-3 flex items-center text-xs text-gray-500">
                            <i data-feather="map-pin" class="w-3 h-3 mr-1 text-emerald-500"></i>
                            <span class="truncate">Jakarta Pusat</span>
                        </div>
                        <div class="flex items-center text-xs mt-1 text-gray-500">
                            <i data-feather="star" class="w-3 h-3 text-yellow-400 fill-current mr-1"></i>
                            <span>4.{{ rand(5,9) }} | Terjual {{ rand(10, 500) }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
