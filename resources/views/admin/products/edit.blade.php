@extends('admin.layout', ['title' => 'Edit Produk'])

@section('content')
    <div class="mb-8">
        <p class="section-kicker">Admin</p>
        <h1 class="section-title">Edit Produk</h1>
        <p class="section-copy">Perbarui detail produk yang sudah ada.</p>
    </div>

    @include('admin.products.form', ['action' => route('admin.products.update', $product), 'method' => 'PUT', 'product' => $product])
@endsection
