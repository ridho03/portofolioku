@extends('layouts.admin')

@section('title', 'Curriculum Vitae')

@section('content')
    <div>
        <p class="text-xs font-semibold uppercase tracking-[.25em] text-cyan-400">Dokumen Profesional</p>
        <h1 class="mt-2 text-3xl font-bold text-white">Curriculum Vitae</h1>
        <p class="mt-2 text-zinc-400">Unggah PDF maksimal 5 MB dan tentukan satu CV aktif.</p>
    </div>

    <form
        action="{{ route('admin.resumes.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form-grid my-6 md:grid-cols-2"
        data-loading-form
        novalidate
    >
        @csrf

        <div class="admin-field">
            <label for="resume-title" class="admin-field-label">Judul <span class="text-red-400">*</span></label>
            <input id="resume-title" name="title" required value="{{ old('title') }}" class="admin-field-control {{ $errors->has('title') ? 'is-invalid' : '' }}" @if($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif>
            <x-field-error name="title" />
        </div>

        <div class="admin-field">
            <label for="resume-version" class="admin-field-label">Versi</label>
            <input id="resume-version" name="version" value="{{ old('version') }}" placeholder="2026" class="admin-field-control {{ $errors->has('version') ? 'is-invalid' : '' }}" @if($errors->has('version')) aria-invalid="true" aria-describedby="version-error" @endif>
            <x-field-error name="version" />
        </div>

        <div class="admin-field md:col-span-2">
            <label for="resume-file" class="admin-field-label">File PDF <span class="text-red-400">*</span></label>
            <input id="resume-file" type="file" name="resume_file" required accept="application/pdf" class="admin-field-control {{ $errors->has('resume_file') ? 'is-invalid' : '' }} file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-zinc-950" @if($errors->has('resume_file')) aria-invalid="true" aria-describedby="resume_file-error" @endif>
            <x-field-error name="resume_file" />
        </div>

        <label class="admin-checkbox-card">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
            <span><span class="block font-medium text-white">Jadikan CV aktif</span><span class="mt-1 block text-xs text-zinc-500">CV ini akan tersedia untuk pengunjung.</span></span>
        </label>

        <div class="flex items-end justify-end">
            <button class="admin-button admin-button-primary" type="submit" data-submit-button data-loading-text="Mengunggah...">
                <span data-button-label>Unggah CV</span>
                <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
            </button>
        </div>
    </form>

    <div class="grid gap-3">
        @forelse ($resumes as $resume)
            <div class="interactive-card flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-bold text-white">
                        {{ $resume->title }}
                        @if ($resume->is_active)
                            <span class="ml-2 rounded-full bg-emerald-400/15 px-2 py-1 text-xs text-emerald-300">Aktif</span>
                        @endif
                    </p>
                    <p class="mt-1 text-sm text-zinc-400">
                        {{ $resume->original_filename }} · {{ number_format($resume->file_size / 1024, 1) }} KB · {{ $resume->download_count }} unduhan
                    </p>
                </div>

                <div class="flex gap-3">
                    @unless ($resume->is_active)
                        <form action="{{ route('admin.resumes.activate', $resume) }}" method="POST" data-loading-form>
                            @csrf
                            @method('PATCH')
                            <button class="font-semibold text-cyan-400 hover:text-cyan-300" type="submit">Aktifkan</button>
                        </form>
                    @endunless

                    <form action="{{ route('admin.resumes.destroy', $resume) }}" method="POST" data-confirm-form data-confirm-message="Hapus CV ini?">
                        @csrf
                        @method('DELETE')
                        <button class="font-semibold text-red-400 hover:text-red-300" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-white/10 p-10 text-center text-zinc-500">Belum ada CV.</div>
        @endforelse
    </div>
@endsection
