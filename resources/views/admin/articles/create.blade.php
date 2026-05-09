@extends('admin.layout', ['title' => 'Tambah Artikel'])

@section('content')
    <div class="mb-8">
        <p class="section-kicker">Admin</p>
        <h1 class="section-title">Tambah Artikel</h1>
        <p class="section-copy">Isi data artikel baru untuk section blog LapStore.</p>
    </div>

    @include('admin.articles.form', ['action' => route('admin.articles.store'), 'method' => 'POST'])
@endsection
