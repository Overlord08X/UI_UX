@extends('admin.layout', ['title' => 'Kelola Artikel'])

@section('content')
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="section-kicker">Admin</p>
            <h1 class="section-title">Kelola Artikel</h1>
            <p class="section-copy">Tambah, ubah, dan hapus artikel teknologi untuk section blog di storefront.</p>
        </div>

        <a href="{{ route('admin.articles.create') }}" class="primary-button px-5 py-3">Tambah Artikel</a>
    </div>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">
        <div class="grid grid-cols-5 bg-white/5 p-4 text-sm font-semibold uppercase tracking-[0.2em] text-slate-300">
            <p>Judul</p>
            <p>Published</p>
            <p>Status</p>
            <p>Gambar</p>
            <p>Aksi</p>
        </div>

        @forelse ($articles as $article)
            <div class="grid grid-cols-5 items-center border-t border-white/10 p-4 text-slate-200">
                <p class="pr-4">{{ $article->title }}</p>
                <p>{{ optional($article->published_at)->format('d M Y H:i') ?? '-' }}</p>
                <p>{{ $article->is_published ? 'Published' : 'Draft' }}</p>
                <p class="truncate pr-4 text-slate-400">{{ $article->image_url }}</p>
                <div class="flex gap-2">
                    <a href="{{ route('admin.articles.edit', $article) }}" class="action-button action-blue">Edit</a>
                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-button action-red">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-6 text-slate-400">Belum ada artikel.</div>
        @endforelse
    </div>
@endsection
