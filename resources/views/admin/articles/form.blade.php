@php
    $currentArticle = $article ?? null;
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6 rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-2 lg:col-span-2">
            <label class="text-sm font-semibold text-slate-300">Judul</label>
            <input type="text" name="title" value="{{ old('title', $currentArticle->title ?? '') }}" class="field-input" required>
            @error('title')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2 lg:col-span-2">
            <label class="text-sm font-semibold text-slate-300">URL Gambar</label>
            <input type="url" name="image_url" value="{{ old('image_url', $currentArticle->image_url ?? '') }}" class="field-input" required>
            @error('image_url')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2 lg:col-span-2">
            <label class="text-sm font-semibold text-slate-300">Published At</label>
            <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($currentArticle?->published_at)->format('Y-m-d\TH:i')) }}" class="field-input">
            @error('published_at')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-2">
        <label class="text-sm font-semibold text-slate-300">Excerpt</label>
        <textarea name="excerpt" class="field-textarea" placeholder="Ringkasan singkat artikel">{{ old('excerpt', $currentArticle->excerpt ?? '') }}</textarea>
        @error('excerpt')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
    </div>

    <div class="space-y-2">
        <label class="text-sm font-semibold text-slate-300">Body</label>
        <textarea name="body" class="field-textarea" placeholder="Isi lengkap artikel">{{ old('body', $currentArticle->body ?? '') }}</textarea>
        @error('body')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
    </div>

    <label class="flex items-center gap-3 text-sm font-semibold text-slate-300">
        <input type="checkbox" name="is_published" value="1" class="h-4 w-4 rounded border-white/20 bg-slate-900" @checked(old('is_published', $currentArticle->is_published ?? false))>
        Publish artikel
    </label>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="primary-button px-6 py-3">Simpan</button>
        <a href="{{ route('admin.articles.index') }}" class="secondary-button px-6 py-3">Batal</a>
    </div>
</form>
