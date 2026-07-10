@extends('admin.dashboard')

@section('header', 'Tambah Produk Baru')

@section('admin_content')
<div class="space-y-6 max-w-4xl">
    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-800">Buat Produk Jualan</h2>
        <p class="text-xs text-gray-500 mt-1">Lengkapi form di bawah untuk merilis produk baru di halaman depan e-commerce.</p>
    </div>

    @include('admin.products.form', ['action' => route('admin.produk.store'), 'method' => 'POST'])
</div>
@endsection
