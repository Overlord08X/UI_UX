@extends('admin.layout', ['title' => 'Tambah Produk'])

@section('content')
    <div class="mb-8">
        <p class="section-kicker">Admin</p>
        <h1 class="section-title">Tambah Produk</h1>
        <p class="section-copy">Isi data produk baru untuk tampil di storefront.</p>
    </div>

    @include('admin.products.form', ['action' => route('admin.products.store'), 'method' => 'POST'])
@endsection
