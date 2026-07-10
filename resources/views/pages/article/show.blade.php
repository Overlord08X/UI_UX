@extends('layouts.main')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 pb-20">
    <!-- Breadcrumbs -->
    <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="hover:text-emerald-500">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <i data-feather="chevron-right" class="w-4 h-4 text-gray-400 mx-1"></i>
                    <a href="{{ route('artikel.index') }}" class="hover:text-emerald-500 ml-1 md:ml-2">Edukasi</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <i data-feather="chevron-right" class="w-4 h-4 text-gray-400 mx-1"></i>
                    <span class="text-gray-700 font-medium ml-1 md:ml-2 truncate max-w-[200px] block">{!! strip_tags($article['title']['rendered']) !!}</span>
                </div>
            </li>
        </ol>
    </nav>
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        @php 
            $img = $article['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/800x400.png?text=No+Image'; 
        @endphp
        <img src="{{ $img }}" class="w-full h-64 md:h-96 object-cover">
        
        <div class="p-6 md:p-10">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-6 leading-tight">{!! $article['title']['rendered'] !!}</h1>
            
            <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 font-bold">
                        {{ substr($article['_embedded']['author'][0]['name'] ?? 'A', 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $article['_embedded']['author'][0]['name'] ?? 'Admin Labstore' }}</p>
                        <p class="text-xs text-gray-500">{{ date('d F Y', strtotime($article['date'])) }}</p>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <button class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:text-emerald-500 hover:bg-emerald-50 transition">
                        <i data-feather="share-2" class="w-4 h-4"></i>
                    </button>
                    <button class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:text-emerald-500 hover:bg-emerald-50 transition">
                        <i data-feather="bookmark" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
            
            <div class="prose max-w-none text-gray-700 lg:prose-lg leading-loose">
                {!! $article['content']['rendered'] !!}
            </div>
            
            <div class="mt-12 pt-8 border-t border-gray-100 flex flex-col items-center">
                <p class="text-gray-500 text-sm mb-4">Apakah artikel ini membantu?</p>
                <div class="flex space-x-4">
                    <button class="px-6 py-2 border border-gray-300 rounded-full font-bold text-gray-600 hover:border-emerald-500 hover:text-emerald-500 transition flex items-center">
                        <i data-feather="thumbs-up" class="w-4 h-4 mr-2"></i> Ya
                    </button>
                    <button class="px-6 py-2 border border-gray-300 rounded-full font-bold text-gray-600 hover:border-gray-500 transition flex items-center">
                        <i data-feather="thumbs-down" class="w-4 h-4 mr-2"></i> Tidak
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
