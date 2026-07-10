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
                    <a href="{{ route('produk.index') }}" class="hover:text-emerald-500 ml-1 md:ml-2">Katalog</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <i data-feather="chevron-right" class="w-4 h-4 text-gray-400 mx-1"></i>
                    <span class="text-gray-700 font-medium ml-1 md:ml-2 truncate max-w-[200px] block">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col lg:flex-row gap-8">
        
        <!-- Left: Image Gallery -->
        <div class="w-full lg:w-1/3 flex-shrink-0">
            <div class="rounded-xl overflow-hidden border border-gray-200 mb-4 relative pt-[100%]">
                <img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover">
            </div>
            <div class="grid grid-cols-4 gap-2">
                <!-- Dummy thumbnails -->
                <div class="border-2 border-emerald-500 rounded-lg overflow-hidden cursor-pointer"><img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" class="w-full aspect-square object-cover"></div>
                <div class="border border-gray-200 rounded-lg overflow-hidden cursor-pointer hover:border-emerald-500 transition"><img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" class="w-full aspect-square object-cover opacity-50"></div>
                <div class="border border-gray-200 rounded-lg overflow-hidden cursor-pointer hover:border-emerald-500 transition"><img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" class="w-full aspect-square object-cover opacity-50"></div>
                <div class="border border-gray-200 rounded-lg overflow-hidden cursor-pointer hover:border-emerald-500 transition"><img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" class="w-full aspect-square object-cover opacity-50"></div>
            </div>
        </div>

        <!-- Center: Product Info -->
        <div class="w-full lg:w-1/3 flex-1">
            <h1 class="text-2xl font-bold text-gray-900 mb-2 leading-tight">{{ $product->name }}</h1>
            
            <div class="flex items-center text-sm text-gray-500 mb-4">
                <span class="text-gray-700 font-semibold mr-1">Terjual 100+</span>
                <span class="mx-2 text-gray-300">•</span>
                <i data-feather="star" class="w-4 h-4 text-yellow-400 fill-current mr-1"></i>
                <span class="text-gray-700 font-semibold">4.8</span> <span class="text-gray-500 ml-1">(50 rating)</span>
            </div>

            <div class="mb-6">
                <p class="text-3xl font-extrabold text-gray-900 mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <div class="flex items-center space-x-2">
                    <span class="bg-red-100 text-red-600 text-xs font-bold px-1.5 py-0.5 rounded">10%</span>
                    <span class="text-sm text-gray-400 line-through">Rp {{ number_format($product->price * 1.1, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="border-t border-b border-gray-100 py-4 mb-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex justify-center items-center font-bold text-xl">L</div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm flex items-center">Labstore Official <i data-feather="check-circle" class="w-3 h-3 text-emerald-500 ml-1"></i></h4>
                        <p class="text-xs text-gray-500 flex items-center mt-1"><i data-feather="map-pin" class="w-3 h-3 mr-1"></i> Jakarta Pusat</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-gray-900 mb-2">Detail Produk</h3>
                <div class="prose max-w-none text-sm text-gray-600 leading-relaxed">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
        </div>

        <!-- Right: Sticky Add to Cart Box -->
        <div class="w-full lg:w-[320px] flex-shrink-0">
            <div class="border border-gray-200 rounded-xl p-4 sticky top-24 shadow-sm bg-white">
                <h3 class="font-bold text-gray-900 mb-4">Atur jumlah dan catatan</h3>
                
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="flex items-center mb-4">
                        <div class="flex items-center border border-gray-300 rounded-lg mr-4">
                            <button type="button" class="px-3 py-1 text-gray-500 hover:text-emerald-500 font-bold disabled:opacity-50" onclick="document.getElementById('qty').stepDown()">-</button>
                            <input type="number" name="qty" id="qty" value="1" min="1" max="{{ $product->stock }}" class="w-12 text-center border-none focus:ring-0 text-gray-800 p-0 font-medium">
                            <button type="button" class="px-3 py-1 text-gray-500 hover:text-emerald-500 font-bold" onclick="document.getElementById('qty').stepUp()">+</button>
                        </div>
                        <span class="text-sm text-gray-500">Stok: <b>{{ $product->stock }}</b></span>
                    </div>
                    
                    <div class="mb-6">
                        <a href="#" class="text-sm font-medium text-emerald-500 hover:text-emerald-600 flex items-center"><i data-feather="edit-3" class="w-3 h-3 mr-1"></i> Tambah Catatan</a>
                    </div>
                    
                    <div class="flex justify-between items-center mb-4 border-t border-gray-100 pt-4">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-bold text-gray-900 text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex flex-col gap-2">
                        <button type="submit" class="w-full bg-emerald-500 text-white py-2.5 rounded-lg font-bold hover:bg-emerald-600 transition shadow-sm flex justify-center items-center">
                            <i data-feather="plus" class="w-4 h-4 mr-2"></i> Keranjang
                        </button>
                        <button type="button" class="w-full bg-white border border-emerald-500 text-emerald-500 py-2.5 rounded-lg font-bold hover:bg-emerald-50 transition">
                            Beli Langsung
                        </button>
                    </div>
                </form>
                
                <div class="mt-4 flex items-center justify-center space-x-4 text-xs text-gray-500">
                    <a href="#" class="flex items-center hover:text-emerald-500"><i data-feather="message-circle" class="w-3 h-3 mr-1"></i> Chat</a>
                    <span class="text-gray-300">|</span>
                    <a href="#" class="flex items-center hover:text-emerald-500"><i data-feather="heart" class="w-3 h-3 mr-1"></i> Wishlist</a>
                    <span class="text-gray-300">|</span>
                    <a href="#" class="flex items-center hover:text-emerald-500"><i data-feather="share-2" class="w-3 h-3 mr-1"></i> Share</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
