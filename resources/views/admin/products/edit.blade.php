@extends('admin.dashboard')

@section('header', 'Edit Produk')

@section('admin_content')
<div class="space-y-6 max-w-4xl">
    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-800">Perbarui Data Produk</h2>
        <p class="text-xs text-gray-500 mt-1">Ubah data produk di bawah untuk memperbarui katalog storefront.</p>
    </div>

    @include('admin.products.form', ['action' => route('admin.produk.update', $product->id), 'method' => 'PUT', 'product' => $product])
</div>
@endsection
