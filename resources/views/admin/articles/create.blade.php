@extends('layouts.admin')

@section('title', 'Tulis Artikel')

@section('content')
    <a href="{{ route('admin.articles.index') }}" class="admin-back-link">← Kembali ke Artikel</a>
    <h1 class="mb-6 mt-3 text-3xl font-bold text-white">Tulis Artikel</h1>

    <form
        action="{{ route('admin.articles.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form-grid"
        data-loading-form
        novalidate
    >
        @csrf
        @include('admin.articles.form')
    </form>
@endsection
