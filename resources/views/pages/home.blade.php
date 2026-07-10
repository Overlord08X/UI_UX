@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
    
    <!-- 1. Hero Banner Carousel (Alpine.js) -->
    @if(count($promoProducts) > 0)
    <section class="mb-10" 
        x-data="{ 
            activeSlide: 0, 
            slideCount: {{ count($promoProducts) }},
            autoPlay() {
                setInterval(() => {
                    this.activeSlide = this.activeSlide === this.slideCount - 1 ? 0 : this.activeSlide + 1
                }, 5000)
            }
        }" 
        x-init="autoPlay()"
    >
        <div class="w-full rounded-3xl overflow-hidden relative shadow-sm h-60 md:h-[340px] bg-gray-100">
            <!-- Carousel Items -->
            @foreach($promoProducts as $index => $product)
                <div x-show="activeSlide === {{ $index }}" 
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 transform translate-x-10"
                     x-transition:enter-end="opacity-100 transform translate-x-0"
                     x-transition:leave="transition ease-in duration-300 absolute inset-0"
                     x-transition:leave-start="opacity-100 transform translate-x-0"
                     x-transition:leave-end="opacity-0 transform -translate-x-10"
                     class="w-full h-full bg-gradient-to-br from-emerald-500 via-emerald-600 to-teal-600 flex items-center justify-between px-8 md:px-16 text-white relative overflow-hidden"
                >
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-yellow-300 via-emerald-900 to-black"></div>

                    <div class="max-w-lg z-10 py-6">
                        <span class="bg-yellow-300 text-emerald-800 text-[10px] md:text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider mb-3 md:mb-4 inline-block">PROMO SPESIAL</span>
                        <h1 class="text-xl md:text-3xl lg:text-4xl font-extrabold tracking-tight mb-2 leading-tight line-clamp-2">
                            {{ $product->name }}
                        </h1>
                        <p class="text-emerald-50 text-xs md:text-sm mb-4 md:mb-6 line-clamp-2 leading-relaxed">
                            {{ $product->description }}
                        </p>
                        <a href="{{ route('produk.show', $product->slug) }}" class="inline-block px-6 py-2.5 bg-white text-emerald-600 font-bold rounded-lg shadow hover:bg-yellow-50 hover:scale-105 transform transition duration-300 text-xs md:text-sm">
                            Beli Sekarang (Rp {{ number_format($product->price, 0, ',', '.') }})
                        </a>
                    </div>
                    <!-- Big Promo Product Image on the Right -->
                    <div class="hidden md:block w-[40%] h-full relative">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="absolute right-0 top-1/2 transform -translate-y-1/2 max-h-[80%] rounded-2xl shadow-lg border-4 border-white/20 object-cover aspect-video hover:rotate-1 transition duration-500">
                    </div>
                </div>
            @endforeach

            <!-- Dots Indicator -->
            <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2 z-20">
                @foreach($promoProducts as $index => $product)
                    <button @click="activeSlide = {{ $index }}" 
                            class="w-2 h-2 rounded-full transition-all duration-300"
                            :class="activeSlide === {{ $index }} ? 'bg-white w-6' : 'bg-white/50 hover:bg-white/80'">
                    </button>
                @endforeach
            </div>
        </div>
    </section>
    @else
    <section class="mb-10">
        <div class="w-full rounded-3xl overflow-hidden relative shadow-sm h-60 md:h-[340px] bg-gradient-to-r from-emerald-500 to-emerald-400 flex items-center px-8 md:px-16 text-white">
            <div>
                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4 leading-tight">Spesial Hari Ini <br> Diskon s.d 90%</h1>
                <p class="text-emerald-50 md:text-lg mb-6">Buruan belanja sekarang sebelum kehabisan. Gratis ongkir ke seluruh Indonesia!</p>
                <a href="{{ route('produk.index') }}" class="px-6 py-2.5 bg-white text-emerald-600 font-bold rounded-lg shadow hover:bg-gray-50 transition">Cek Sekarang</a>
            </div>
        </div>
    </section>
    @endif

    <!-- 2. Kategori Grid (Bulat) -->
    <section class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-10">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Kategori Pilihan</h2>
        <div class="flex space-x-4 md:space-x-8 overflow-x-auto no-scrollbar pb-2">
            @php
                $categories = [
                    ['icon' => 'monitor', 'label' => 'Elektronik', 'color' => 'bg-blue-50 text-blue-500 border-blue-100'],
                    ['icon' => 'smartphone', 'label' => 'Handphone', 'color' => 'bg-emerald-50 text-emerald-500 border-emerald-100'],
                    ['icon' => 'watch', 'label' => 'Smartwatch', 'color' => 'bg-purple-50 text-purple-500 border-purple-100'],
                    ['icon' => 'cpu', 'label' => 'Komputer', 'color' => 'bg-orange-50 text-orange-500 border-orange-100'],
                    ['icon' => 'camera', 'label' => 'Kamera', 'color' => 'bg-pink-50 text-pink-500 border-pink-100'],
                    ['icon' => 'speaker', 'label' => 'Audio', 'color' => 'bg-indigo-50 text-indigo-500 border-indigo-100'],
                    ['icon' => 'gift', 'label' => 'Voucher', 'color' => 'bg-yellow-50 text-yellow-600 border-yellow-100'],
                ];
            @endphp
            
            @foreach($categories as $cat)
            <div class="flex flex-col items-center min-w-[70px] md:min-w-[90px] cursor-pointer group">
                <div class="w-14 h-14 md:w-16 md:h-16 rounded-full flex items-center justify-center transition border group-hover:shadow-md {{ $cat['color'] }}">
                    <i data-feather="{{ $cat['icon'] }}" class="w-6 h-6 md:w-7 md:h-7"></i>
                </div>
                <span class="text-xs md:text-sm text-gray-600 mt-3 font-medium text-center">{{ $cat['label'] }}</span>
            </div>
            @endforeach
        </div>
    </section>

    <!-- 3. Flash Sale (Alpine.js Countdown) -->
    <section class="mb-10 relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-500 to-emerald-600 p-6 shadow-sm"
        x-data="{ 
            timeLeft: 3600 * 3 + 1800, // 3 hours 30 mins
            formatTime(seconds) {
                let h = Math.floor(seconds / 3600);
                let m = Math.floor((seconds % 3600) / 60);
                let s = seconds % 60;
                return {
                    hours: h.toString().padStart(2, '0'),
                    minutes: m.toString().padStart(2, '0'),
                    seconds: s.toString().padStart(2, '0')
                };
            }
        }" 
        x-init="setInterval(() => { if(timeLeft > 0) timeLeft-- }, 1000)"
    >
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <h2 class="text-2xl font-extrabold text-white flex items-center">
                    <i data-feather="zap" class="w-6 h-6 mr-2 fill-current text-yellow-300"></i> Kejar Diskon
                </h2>
                <!-- Timer -->
                <div class="flex items-center space-x-1.5 font-bold text-lg">
                    <div class="bg-red-600 text-white px-2 py-1 rounded shadow-sm" x-text="formatTime(timeLeft).hours"></div>
                    <span class="text-white">:</span>
                    <div class="bg-red-600 text-white px-2 py-1 rounded shadow-sm" x-text="formatTime(timeLeft).minutes"></div>
                    <span class="text-white">:</span>
                    <div class="bg-red-600 text-white px-2 py-1 rounded shadow-sm" x-text="formatTime(timeLeft).seconds"></div>
                </div>
            </div>
            <a href="#" class="text-white hover:text-emerald-100 font-medium text-sm mt-4 md:mt-0">Lihat Semua &rarr;</a>
        </div>

        <!-- Horizontal Scrollable Products -->
        <div class="flex space-x-4 overflow-x-auto no-scrollbar pb-4">
            @foreach($featuredProducts->take(5) as $product)
            <a href="{{ route('produk.show', $product->slug) }}" class="min-w-[160px] md:min-w-[200px] bg-white rounded-xl shadow-sm border border-transparent hover:border-emerald-200 transition transform hover:-translate-y-1 flex flex-col group overflow-hidden">
                <div class="w-full pt-[100%] relative bg-gray-50">
                    <!-- Lazy Loading Image -->
                    <img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" alt="{{ $product->name }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                    <!-- Badge Diskon -->
                    <div class="absolute top-0 right-0 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-bl-lg">
                        -{{ rand(30, 70) }}%
                    </div>
                </div>
                <div class="p-3 flex flex-col flex-grow">
                    <h3 class="text-sm text-gray-700 line-clamp-2 leading-tight group-hover:text-emerald-600 transition">{{ $product->name }}</h3>
                    <p class="text-base font-extrabold text-gray-900 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <div class="mt-2 w-full bg-gray-200 rounded-full h-1.5">
                        <div class="bg-red-500 h-1.5 rounded-full" style="width: {{ rand(30, 90) }}%"></div>
                    </div>
                    <p class="text-[10px] text-gray-500 mt-1">Segera Habis</p>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- 4. Infinite Scroll Rekomendasi (Visual Structure) -->
    <section>
        <div class="flex justify-between items-center mb-6 sticky top-[64px] bg-[#f3f4f5] z-30 py-4 border-b border-gray-200">
            <h2 class="text-xl md:text-2xl font-extrabold text-gray-900 tracking-tight">Rekomendasi Untukmu</h2>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 md:gap-4">
            @foreach($featuredProducts as $product)
            <a href="{{ route('produk.show', $product->slug) }}" class="bg-white rounded-xl flex flex-col shadow-sm border border-gray-200 hover:shadow-lg transition transform hover:-translate-y-1 overflow-hidden group">
                <div class="w-full pt-[100%] relative bg-gray-50">
                    <img src="{{ $product->image_url ?? asset('images/no-image.jpg') }}" alt="{{ $product->name }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                </div>
                <div class="p-3 flex flex-col flex-grow">
                    <h3 class="text-sm text-gray-700 line-clamp-2 leading-tight group-hover:text-emerald-600 transition">{{ $product->name }}</h3>
                    <p class="text-base font-bold text-gray-900 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    
                    @if($product->stock > 0)
                        <div class="flex items-center mt-1 space-x-1">
                            <span class="bg-red-100 text-red-600 text-[10px] font-bold px-1 rounded">10%</span>
                            <span class="text-sm text-gray-500 line-through">Rp {{ number_format($product->price * 1.1, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    
                    <div class="mt-auto pt-3 flex items-center text-xs text-gray-600">
                        <i data-feather="map-pin" class="w-3 h-3 mr-1 text-emerald-500"></i>
                        <span class="truncate text-gray-700 font-medium">Labstore Official</span>
                    </div>
                    <div class="flex items-center text-xs mt-1 text-gray-600">
                        <i data-feather="star" class="w-3 h-3 text-yellow-400 fill-current mr-1"></i>
                        <span>4.{{ rand(5,9) }} | Terjual {{ rand(10, 500) }}+</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <!-- Load More Spinner Placeholder -->
        <div class="flex justify-center mt-8">
            <button class="px-8 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg shadow-sm hover:bg-gray-50 transition">
                Muat Lebih Banyak
            </button>
        </div>
    </section>
</div>
@endsection
