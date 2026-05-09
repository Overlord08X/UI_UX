<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'LapStore Admin' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
        <div class="mx-auto max-w-7xl px-6 py-8 lg:px-8">
            <div class="mb-8 flex items-center justify-between rounded-[2rem] border border-white/10 bg-white/5 px-6 py-4 backdrop-blur">
                <div>
                    <p class="brand-mark">LAPSTORE</p>
                    <p class="brand-subtitle">Admin Panel</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('admin.products.index') }}" class="secondary-button px-4 py-2">Produk</a>
                    <a href="{{ route('admin.articles.index') }}" class="secondary-button px-4 py-2">Artikel</a>
                    <a href="{{ url('/') }}" class="secondary-button px-4 py-2">Lihat Store</a>
                </div>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </div>
    </body>
</html>
