@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Edukasi & Inspirasi</h1>
        <div class="hidden md:flex space-x-2">
            <button class="px-4 py-2 bg-emerald-50 text-emerald-600 font-bold rounded-full text-sm">Semua</button>
            <button class="px-4 py-2 bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 rounded-full text-sm font-medium transition">Promo</button>
            <button class="px-4 py-2 bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 rounded-full text-sm font-medium transition">Tips Belanja</button>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($articles as $article)
        <a href="{{ route('artikel.show', $article['slug']) }}" class="flex flex-col bg-white rounded-xl shadow-sm hover:shadow-lg transition-all border border-gray-100 overflow-hidden group">
            @php 
                $img = $article['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/600x400.png?text=No+Image'; 
            @endphp
            <div class="relative overflow-hidden w-full h-56">
                <img src="{{ $img }}" alt="Thumbnail" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-gray-800">
                    {{ date('d M Y', strtotime($article['date'])) }}
                </div>
            </div>
            
            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 mb-2 leading-tight line-clamp-2 group-hover:text-emerald-500 transition">
                        {!! $article['title']['rendered'] !!}
                    </h2>
                    <div class="text-gray-500 mb-4 line-clamp-2 text-sm leading-relaxed">
                        {!! strip_tags($article['excerpt']['rendered']) !!}
                    </div>
                </div>
                <div class="flex items-center text-emerald-500 font-bold text-sm">
                    Baca Selengkapnya <i data-feather="arrow-right" class="w-4 h-4 ml-1"></i>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
