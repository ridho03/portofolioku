@extends('layouts.admin')

@section('title', 'Edit Proyek')

@section('content')
    <a href="{{ route('admin.projects.index') }}" class="admin-back-link">← Kembali ke Proyek</a>
    <h1 class="mb-6 mt-3 text-3xl font-bold text-white">Edit Proyek</h1>

    <x-admin-alerts />

    <form
        action="{{ route('admin.projects.update', $project) }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form-grid"
        data-loading-form
        novalidate
    >
        @csrf
        @method('PUT')
        @include('admin.projects.form')
    </form>

    @include('admin.projects.gallery-manager')
@endsection
