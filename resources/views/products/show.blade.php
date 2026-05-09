<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $product->name }} - LapStore</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
        <div class="page-shell">
            <div class="hero-glow hero-glow-orange"></div>
            <div class="hero-glow hero-glow-cyan"></div>

            <header class="site-header">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-4 lg:px-8">
                    <div>
                        <p class="brand-mark">LAPSTORE</p>
                        <p class="brand-subtitle">Product detail</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.products.index') }}" class="ghost-button">Admin</a>
                        <a href="{{ url('/') }}" class="ghost-button">Kembali</a>
                    </div>
                </div>
            </header>

            <main class="mx-auto grid max-w-7xl gap-12 px-6 py-16 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-24">
                <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 p-4 shadow-2xl shadow-black/20">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full min-h-[420px] w-full rounded-[1.5rem] object-cover">
                </div>

                <div class="space-y-8">
                    <div class="pill pill-accent">
                        <span class="status-dot"></span>
                        Stock {{ $product->stock }}
                    </div>

                    <div class="space-y-4">
                        <h1 class="display-title">{{ $product->name }}</h1>
                        <p class="text-3xl font-black text-orange-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="lead-copy">{{ $product->description }}</p>
                    </div>

                    <ul class="grid gap-3 text-slate-300 sm:grid-cols-2">
                        @foreach ($product->specs ?? [] as $spec)
                            <li class="feature-chip">✔ {{ $spec }}</li>
                        @endforeach
                    </ul>

                    <div class="flex flex-col gap-4 sm:flex-row">
                        <button class="primary-button px-8 py-4">Tambah ke Keranjang</button>
                        <button class="secondary-button px-8 py-4">Wishlist</button>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
