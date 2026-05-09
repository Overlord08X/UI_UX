@php
    $currentProduct = $product ?? null;
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6 rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-300">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $currentProduct->name ?? '') }}" class="field-input" required>
            @error('name')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-300">Harga</label>
            <input type="number" name="price" value="{{ old('price', $currentProduct->price ?? '') }}" class="field-input" required>
            @error('price')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-300">URL Gambar</label>
            <input type="url" name="image_url" value="{{ old('image_url', $currentProduct->image_url ?? '') }}" class="field-input" required>
            @error('image_url')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-300">Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $currentProduct->stock ?? 0) }}" class="field-input" required>
            @error('stock')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-2">
        <label class="text-sm font-semibold text-slate-300">Spesifikasi</label>
        <textarea name="specs" class="field-textarea" placeholder="Satu spesifikasi per baris">{{ old('specs', $currentProduct ? implode("\n", $currentProduct->specs ?? []) : '') }}</textarea>
        @error('specs')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
    </div>

    <div class="space-y-2">
        <label class="text-sm font-semibold text-slate-300">Deskripsi</label>
        <textarea name="description" class="field-textarea">{{ old('description', $currentProduct->description ?? '') }}</textarea>
        @error('description')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
    </div>

    <label class="flex items-center gap-3 text-sm font-semibold text-slate-300">
        <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-white/20 bg-slate-900" @checked(old('is_featured', $currentProduct->is_featured ?? false))>
        Jadikan featured product
    </label>

    <div class="flex flex-col gap-3 sm:flex-row">
        <button type="submit" class="primary-button px-6 py-3">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="secondary-button px-6 py-3">Batal</a>
    </div>
</form>
