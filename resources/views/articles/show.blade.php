<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $article->title }} - LapStore</title>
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
                        <p class="brand-subtitle">Article detail</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.articles.index') }}" class="ghost-button">Admin</a>
                        <a href="{{ url('/#blog') }}" class="ghost-button">Kembali</a>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-5xl px-6 py-16 lg:px-8 lg:py-24">
                <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-96 w-full object-cover">

                    <div class="space-y-6 p-6 lg:p-10">
                        <div class="pill pill-accent">
                            <span class="status-dot"></span>
                            {{ optional($article->published_at)->format('d M Y') ?? 'Unpublished' }}
                        </div>

                        <h1 class="text-4xl font-black tracking-tight text-white lg:text-6xl">{{ $article->title }}</h1>
                        <p class="max-w-3xl text-lg leading-8 text-slate-300">{{ $article->excerpt }}</p>

                        <div class="prose prose-invert max-w-none prose-p:text-slate-300 prose-headings:text-white">
                            <p>{{ $article->body }}</p>
                        </div>
                    </div>
                </article>
            </main>
        </div>
    </body>
</html>
