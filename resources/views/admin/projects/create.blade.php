@extends('layouts.admin')

@section('title', 'Tambah Proyek')

@section('content')
    <a href="{{ route('admin.projects.index') }}" class="admin-back-link">← Kembali ke Proyek</a>
    <h1 class="mb-6 mt-3 text-3xl font-bold text-white">Tambah Proyek</h1>

    <x-admin-alerts />

    <form
        action="{{ route('admin.projects.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form-grid"
        data-loading-form
        novalidate
    >
        @csrf
        @include('admin.projects.form')
    </form>
@endsection
