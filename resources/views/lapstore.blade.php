<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="LapStore - marketplace laptop second, artikel teknologi, dan dashboard admin dalam satu tampilan modern.">

        <title>LapStore</title>

        @fonts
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
                        <p class="brand-subtitle">Laravel marketplace concept</p>
                    </div>

                    <nav class="hidden items-center gap-8 text-sm font-medium text-slate-300 md:flex">
                        <a href="#landing" class="nav-link">Home</a>
                        <a href="#products" class="nav-link">Produk</a>
                        <a href="#blog" class="nav-link">Artikel</a>
                        <a href="#dashboard" class="nav-link">Dashboard</a>
                    </nav>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.products.index') }}" class="ghost-button">Login</a>
                    </div>
                </div>
            </header>

            <main class="relative">
                <section id="landing" class="mx-auto grid max-w-7xl gap-12 px-6 py-16 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-24">
                    <div class="space-y-8">
                        <div class="pill pill-accent">
                            <span class="status-dot"></span>
                            Marketplace Laptop Second
                        </div>

                        <div class="space-y-6">
                            <h1 class="display-title">
                                Cari laptop second berkualitas dengan harga terbaik.
                            </h1>

                            <p class="lead-copy">
                                Platform jual beli laptop second modern dengan katalog produk, artikel teknologi, checkout, dan dashboard admin berbasis Laravel.
                            </p>
                        </div>

                        <div class="flex flex-col gap-4 sm:flex-row">
                            <a href="#products" class="primary-button">Belanja Sekarang</a>
                            <a href="#blog" class="secondary-button">Lihat Artikel</a>
                        </div>

                        <div class="grid max-w-xl grid-cols-3 gap-4">
                            @foreach ($stats as $stat)
                                <div class="stat-card">
                                    <p class="stat-label">{{ $stat['label'] }}</p>
                                    <p class="stat-value">{{ $stat['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-orange-500/25 to-cyan-400/10 blur-2xl"></div>
                        <div class="featured-card">
                            <img
                                src="{{ $featuredProduct['image'] }}"
                                alt="{{ $featuredProduct['name'] }}"
                                class="h-[520px] w-full object-cover"
                            >
                            <div class="overlay-fade"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <div class="info-banner">
                                    <div>
                                        <p class="muted-text">Featured laptop</p>
                                        <h2 class="text-2xl font-black text-white">{{ $featuredProduct['name'] }}</h2>
                                    </div>

                                    <div class="text-right">
                                        <p class="muted-text">Mulai dari</p>
                                        <p class="text-2xl font-black text-orange-400">{{ $featuredProduct['price'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="products" class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <p class="section-kicker">Katalog</p>
                            <h3 class="section-title">Katalog Produk</h3>
                            <p class="section-copy">Data produk dan artikel diambil dari database Laravel dan bisa dikelola dari admin panel.</p>
                        </div>

                        <div class="w-full max-w-md rounded-2xl border border-white/10 bg-white/5 p-2 backdrop-blur">
                            <input
                                id="product-search"
                                type="text"
                                placeholder="Cari laptop..."
                                class="w-full rounded-xl border border-transparent bg-transparent px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:border-orange-400/40 focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="grid gap-8 md:grid-cols-2 xl:grid-cols-3" id="product-grid">
                        @foreach ($products as $product)
                            <article class="product-card group" data-product-name="{{ strtolower($product['name']) }}">
                                <div class="relative">
                                    <img
                                        src="{{ $product['image'] }}"
                                        alt="{{ $product['name'] }}"
                                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                    <div class="overlay-fade"></div>
                                </div>

                                <div class="space-y-5 p-6">
                                    <div>
                                        <p class="badge-label">Refurbished</p>
                                        <h4 class="mt-2 text-2xl font-bold text-white">{{ $product['name'] }}</h4>
                                        <p class="mt-3 text-2xl font-black text-orange-400">{{ $product['price'] }}</p>
                                    </div>

                                    <div class="flex gap-3">
                                        <a href="{{ route('products.show', $product['slug']) }}" class="primary-button flex-1">Detail Produk</a>
                                        <button class="icon-button" aria-label="Tambah ke keranjang">🛒</button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section class="border-y border-white/10 bg-slate-950/70 py-20">
                    <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-2 lg:px-8">
                            <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/80 p-4 shadow-2xl shadow-black/20">
                            <img
                                src="{{ $featuredProduct['image'] }}"
                                alt="{{ $featuredProduct['name'] }}"
                                class="h-full min-h-[420px] w-full rounded-[1.5rem] object-cover"
                            >
                        </div>

                        <div class="space-y-8">
                            <div class="pill pill-success">
                                <span class="status-dot"></span>
                                Ready Stock
                            </div>

                            <div class="space-y-4">
                                <h3 class="text-5xl font-black tracking-tight text-white">{{ $featuredProduct['name'] }}</h3>
                                <p class="text-3xl font-black text-orange-400">{{ $featuredProduct['price'] }}</p>
                                <p class="max-w-2xl text-lg leading-8 text-slate-300">
                                    Laptop second premium dengan performa tinggi untuk coding, desain, dan kebutuhan profesional.
                                </p>
                            </div>

                            <ul class="grid gap-3 text-slate-300 sm:grid-cols-2">
                                @foreach ($featuredProduct['specs'] as $spec)
                                    <li class="feature-chip">✔ {{ $spec }}</li>
                                @endforeach
                            </ul>

                            <div class="flex flex-col gap-4 sm:flex-row">
                                <button class="primary-button px-8 py-4">Tambah ke Keranjang</button>
                                <button class="secondary-button px-8 py-4">Wishlist</button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div class="mb-10 flex items-end justify-between">
                        <div>
                            <p class="section-kicker">Checkout</p>
                            <h3 class="section-title">Keranjang</h3>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">
                        <div class="flex flex-col gap-4 border-b border-white/10 p-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h4 class="text-xl font-bold text-white">{{ $cartItem['name'] }}</h4>
                                <p class="text-slate-400">Qty: {{ $cartItem['quantity'] }}</p>
                            </div>

                            <p class="text-xl font-black text-orange-400">{{ $cartItem['price'] }}</p>
                        </div>

                        <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-slate-400">Subtotal</p>
                                <h4 class="text-3xl font-black text-white">{{ $cartItem['price'] }}</h4>
                            </div>

                            <button class="primary-button px-8 py-4">Checkout</button>
                        </div>
                    </div>
                </section>

                <section class="border-y border-white/10 bg-slate-950/70 py-20">
                    <div class="mx-auto max-w-5xl px-6 lg:px-8">
                        <p class="section-kicker">Pembayaran</p>
                        <h3 class="section-title">Pembayaran</h3>

                        <div class="mt-10 grid gap-8 lg:grid-cols-2">
                            <div class="space-y-4">
                                <input
                                    type="text"
                                    placeholder="Nama Lengkap"
                                    class="field-input"
                                >

                                <textarea
                                    placeholder="Alamat Lengkap"
                                    class="field-textarea"
                                ></textarea>
                            </div>

                            <div class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-black/20">
                                <h4 class="text-2xl font-bold text-white">Ringkasan Order</h4>

                                <div class="mt-6 flex items-center justify-between text-slate-300">
                                    <p>ThinkPad X1 Carbon</p>
                                    <p>Rp 8.500.000</p>
                                </div>

                                <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-6 text-xl font-black text-white">
                                    <p>Total</p>
                                    <p>Rp 8.500.000</p>
                                </div>

                                <button class="primary-button mt-8 w-full py-4">Bayar Sekarang</button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <p class="section-kicker">Transaksi</p>
                    <h3 class="section-title">History Transaksi</h3>

                    <div class="mt-10 overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">
                        <div class="grid grid-cols-4 bg-white/5 p-4 text-sm font-semibold uppercase tracking-[0.2em] text-slate-300">
                            <p>Invoice</p>
                            <p>Produk</p>
                            <p>Status</p>
                            <p>Total</p>
                        </div>

                        <div class="grid grid-cols-4 border-t border-white/10 p-4 text-slate-200">
                                <p>{{ $historyItem['invoice'] }}</p>
                                <p>{{ $historyItem['product'] }}</p>
                                <p class="font-semibold text-emerald-400">{{ $historyItem['status'] }}</p>
                                <p>{{ $historyItem['total'] }}</p>
                        </div>
                    </div>
                </section>

                <section id="blog" class="bg-gradient-to-b from-slate-950 to-slate-900 py-20">
                    <div class="mx-auto max-w-7xl px-6 lg:px-8">
                        <div class="mb-10">
                            <p class="section-kicker">Blog</p>
                            <h3 class="section-title">Artikel Teknologi</h3>
                            <p class="section-copy">UI blog menggunakan konsep WordPress CMS.</p>
                        </div>

                        <div class="grid gap-8 lg:grid-cols-2">
                            @foreach ($articles as $article)
                                <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-white shadow-2xl shadow-black/20">
                                    <img
                                        src="{{ $article['image'] }}"
                                        alt="{{ $article['title'] }}"
                                        class="h-64 w-full object-cover"
                                    >

                                    <div class="space-y-4 p-6 text-slate-900">
                                        <span class="inline-flex rounded-full bg-orange-100 px-3 py-1 text-sm font-semibold text-orange-600">Blog</span>
                                        <h4 class="text-2xl font-bold">{{ $article['title'] }}</h4>
                                        <p class="text-slate-600">Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium, pariatur.</p>
                                        <a href="{{ route('articles.show', $article['slug']) }}" class="inline-flex rounded-xl bg-orange-500 px-6 py-3 font-semibold text-white transition hover:bg-orange-600">
                                            Baca Artikel
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section id="dashboard" class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                    <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <p class="section-kicker">Admin</p>
                            <h3 class="section-title">Dashboard Admin</h3>
                            <p class="section-copy">Laravel Admin Panel UI.</p>
                        </div>

                        <button class="primary-button px-6 py-3">Export Report</button>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($dashboardMetrics as $metric)
                            <div class="metric-card">
                                <p class="stat-label">{{ $metric['label'] }}</p>
                                <h4 class="stat-value mt-4">{{ $metric['value'] }}</h4>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10 overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">
                        <div class="flex items-center justify-between border-b border-white/10 p-6">
                            <h4 class="text-2xl font-bold text-white">Kelola Produk</h4>
                            <a href="{{ route('admin.products.create') }}" class="primary-button px-4 py-2">Tambah Produk</a>
                        </div>

                        <div class="grid grid-cols-4 bg-white/5 p-4 text-sm font-semibold uppercase tracking-[0.2em] text-slate-300">
                            <p>Nama</p>
                            <p>Harga</p>
                            <p>Stok</p>
                            <p>Aksi</p>
                        </div>

                        <div class="grid grid-cols-4 items-center border-t border-white/10 p-4 text-slate-200">
                            <p>{{ $manageProduct['name'] }}</p>
                            <p>{{ $manageProduct['price'] }}</p>
                            <p>{{ $manageProduct['stock'] }}</p>
                            <div class="flex gap-2">
                                <button class="action-button action-blue">Edit</button>
                                <button class="action-button action-red">Hapus</button>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="border-t border-white/10 bg-slate-950/90 py-10">
                <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                    <div>
                        <p class="brand-mark">LAPSTORE</p>
                        <p class="mt-2 max-w-xl text-slate-400">UI marketplace laptop second berbasis Laravel & WordPress.</p>
                    </div>

                    <div class="flex gap-6 text-slate-300">
                        <a href="#" class="nav-link">Instagram</a>
                        <a href="#" class="nav-link">TikTok</a>
                        <a href="#" class="nav-link">YouTube</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
