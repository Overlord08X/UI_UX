@extends('admin.layout', ['title' => 'Edit Artikel'])

@section('content')
    <div class="mb-8">
        <p class="section-kicker">Admin</p>
        <h1 class="section-title">Edit Artikel</h1>
        <p class="section-copy">Perbarui isi artikel yang sudah ada.</p>
    </div>

    @include('admin.articles.form', ['action' => route('admin.articles.update', $article), 'method' => 'PUT', 'article' => $article])
@endsection
