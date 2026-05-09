@extends('admin.layout', ['title' => 'Kelola Produk'])

@section('content')
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="section-kicker">Admin</p>
            <h1 class="section-title">Kelola Produk</h1>
            <p class="section-copy">Tambah, ubah, dan hapus produk yang tampil di halaman LapStore.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="primary-button px-5 py-3">Tambah Produk</a>
    </div>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">
        <div class="grid grid-cols-5 bg-white/5 p-4 text-sm font-semibold uppercase tracking-[0.2em] text-slate-300">
            <p>Nama</p>
            <p>Harga</p>
            <p>Stok</p>
            <p>Featured</p>
            <p>Aksi</p>
        </div>

        @forelse ($products as $product)
            <div class="grid grid-cols-5 items-center border-t border-white/10 p-4 text-slate-200">
                <p>{{ $product->name }}</p>
                <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p>{{ $product->stock }}</p>
                <p>{{ $product->is_featured ? 'Ya' : 'Tidak' }}</p>
                <div class="flex gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="action-button action-blue">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-button action-red">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-6 text-slate-400">Belum ada produk.</div>
        @endforelse
    </div>
@endsection
