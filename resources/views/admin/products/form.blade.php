@php
    $currentProduct = $product ?? null;
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6 bg-white p-8 rounded-2xl border border-gray-200 shadow-sm max-w-3xl">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-6 md:grid-cols-2">
        <!-- Nama Produk -->
        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $currentProduct->name ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
            @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        <!-- Harga -->
        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $currentProduct->price ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
            @error('price')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        <!-- URL Gambar -->
        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">URL Gambar Produk</label>
            <input type="url" name="image_url" value="{{ old('image_url', $currentProduct->image_url ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
            @error('image_url')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        <!-- Stok -->
        <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700">Stok Barang</label>
            <input type="number" name="stock" value="{{ old('stock', $currentProduct->stock ?? 0) }}" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>
            @error('stock')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <!-- Spesifikasi -->
    <div class="space-y-2">
        <label class="text-sm font-bold text-gray-700">Spesifikasi Detail (Satu spek per baris)</label>
        <textarea name="specs" rows="4" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" placeholder="Contoh:&#10;CPU: Intel Core i7&#10;RAM: 16GB DDR4&#10;SSD: 512GB NVMe">{{ old('specs', $currentProduct ? implode("\n", $currentProduct->specs ?? []) : '') }}</textarea>
        @error('specs')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Deskripsi -->
    <div class="space-y-2">
        <label class="text-sm font-bold text-gray-700">Deskripsi Panjang Produk</label>
        <textarea name="description" rows="5" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 bg-white text-gray-800" required>{{ old('description', $currentProduct->description ?? '') }}</textarea>
        @error('description')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Featured Checkbox -->
    <label class="flex items-center gap-3 text-sm font-bold text-gray-700 cursor-pointer">
        <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500" @checked(old('is_featured', $currentProduct->is_featured ?? false))>
        Tampilkan di Promo / Banner Beranda (*Featured Product*)
    </label>

    <!-- Buttons -->
    <div class="flex flex-col gap-3 sm:flex-row pt-4 border-t border-gray-100">
        <button type="submit" class="inline-flex items-center justify-center px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg shadow-sm transition">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.produk.index') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-lg transition">
            Batal
        </a>
    </div>
</form>
