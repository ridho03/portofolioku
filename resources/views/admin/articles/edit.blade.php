@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
    <a href="{{ route('admin.articles.index') }}" class="admin-back-link">← Kembali ke Artikel</a>
    <h1 class="mb-6 mt-3 text-3xl font-bold text-white">Edit Artikel</h1>

    <form
        action="{{ route('admin.articles.update', $article) }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form-grid"
        data-loading-form
        novalidate
    >
        @csrf
        @method('PUT')
        @include('admin.articles.form')
    </form>
@endsection
