@extends('layouts.admin')

@section('title', 'Profil')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-[.25em] text-cyan-400">Identitas Profesional</p>
        <h1 class="mt-2 text-3xl font-bold text-white">Profil Portofolio</h1>
        <p class="mt-2 text-zinc-400">Informasi ini akan ditampilkan pada halaman publik.</p>
    </div>

    <form
        action="{{ route('admin.profile.update') }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form-grid md:grid-cols-2"
        data-loading-form
        novalidate
    >
        @csrf
        @method('PUT')

        @php
            $fields = [
                ['name' => 'full_name', 'label' => 'Nama Lengkap', 'required' => true],
                ['name' => 'professional_title', 'label' => 'Profesi / Bidang', 'required' => true],
                ['name' => 'public_email', 'label' => 'Email Publik', 'type' => 'email'],
                ['name' => 'phone', 'label' => 'Nomor Telepon'],
                ['name' => 'whatsapp_number', 'label' => 'Nomor WhatsApp'],
                ['name' => 'location', 'label' => 'Lokasi'],
                ['name' => 'availability_status', 'label' => 'Status Ketersediaan'],
                ['name' => 'years_experience', 'label' => 'Tahun Pengalaman', 'type' => 'number', 'min' => 0, 'max' => 99],
                ['name' => 'completed_projects', 'label' => 'Proyek Selesai', 'type' => 'number', 'min' => 0, 'max' => 9999],
            ];
        @endphp

        @foreach ($fields as $field)
            @php
                $name = $field['name'];
                $hasError = $errors->has($name);
            @endphp

            <div class="admin-field">
                <label for="field-{{ $name }}" class="admin-field-label">
                    {{ $field['label'] }}
                    @if ($field['required'] ?? false)
                        <span class="text-red-400" aria-hidden="true">*</span>
                    @endif
                </label>

                <input
                    id="field-{{ $name }}"
                    type="{{ $field['type'] ?? 'text' }}"
                    name="{{ $name }}"
                    value="{{ old($name, $profile->{$name}) }}"
                    @required($field['required'] ?? false)
                    @if (isset($field['min'])) min="{{ $field['min'] }}" @endif
                    @if (isset($field['max'])) max="{{ $field['max'] }}" @endif
                    class="admin-field-control {{ $hasError ? 'is-invalid' : '' }}"
                    @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
                >

                <x-field-error :name="$name" />
            </div>
        @endforeach

        <div class="admin-field md:col-span-2">
            <label for="field-short-description" class="admin-field-label">Deskripsi Singkat</label>
            <textarea
                id="field-short-description"
                name="short_description"
                rows="3"
                class="admin-field-control min-h-28 resize-y {{ $errors->has('short_description') ? 'is-invalid' : '' }}"
                @if ($errors->has('short_description')) aria-invalid="true" aria-describedby="short_description-error" @endif
            >{{ old('short_description', $profile->short_description) }}</textarea>
            <x-field-error name="short_description" />
        </div>

        <div class="admin-field md:col-span-2">
            <label for="field-biography" class="admin-field-label">Biografi</label>
            <textarea
                id="field-biography"
                name="biography"
                rows="8"
                class="admin-field-control min-h-52 resize-y {{ $errors->has('biography') ? 'is-invalid' : '' }}"
                @if ($errors->has('biography')) aria-invalid="true" aria-describedby="biography-error" @endif
            >{{ old('biography', $profile->biography) }}</textarea>
            <x-field-error name="biography" />
        </div>

        <div class="admin-field">
            <label for="profile-photo" class="admin-field-label">
                Foto Profil <span class="font-normal text-zinc-500">(maks. 2 MB)</span>
            </label>

            <input
                id="profile-photo"
                type="file"
                name="profile_photo"
                accept="image/jpeg,image/png,image/webp"
                class="admin-field-control {{ $errors->has('profile_photo') ? 'is-invalid' : '' }} file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-zinc-950 hover:file:bg-cyan-300"
                data-image-input
                data-preview-target="preview-profile-photo"
                @if ($errors->has('profile_photo')) aria-invalid="true" aria-describedby="profile_photo-error" @endif
            >

            <x-field-error name="profile_photo" />

            <div class="mt-3 overflow-hidden rounded-xl border border-white/10 bg-zinc-950/60 p-3">
                <img
                    id="preview-profile-photo"
                    src="{{ $profile->profile_photo ? asset('storage/'.$profile->profile_photo) : '' }}"
                    alt="Preview foto profil"
                    class="{{ $profile->profile_photo ? '' : 'hidden' }} h-36 w-36 rounded-xl object-cover"
                    data-preview-image
                >
                <p class="{{ $profile->profile_photo ? 'hidden' : '' }} text-sm text-zinc-500" data-preview-placeholder>
                    Preview foto akan tampil di sini.
                </p>
            </div>
        </div>

        <div class="admin-field">
            <label for="cover-image" class="admin-field-label">
                Gambar Sampul <span class="font-normal text-zinc-500">(maks. 4 MB)</span>
            </label>

            <input
                id="cover-image"
                type="file"
                name="cover_image"
                accept="image/jpeg,image/png,image/webp"
                class="admin-field-control {{ $errors->has('cover_image') ? 'is-invalid' : '' }} file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-zinc-950 hover:file:bg-cyan-300"
                data-image-input
                data-preview-target="preview-cover-image"
                @if ($errors->has('cover_image')) aria-invalid="true" aria-describedby="cover_image-error" @endif
            >

            <x-field-error name="cover_image" />

            <div class="mt-3 overflow-hidden rounded-xl border border-white/10 bg-zinc-950/60 p-3">
                <img
                    id="preview-cover-image"
                    src="{{ $profile->cover_image ? asset('storage/'.$profile->cover_image) : '' }}"
                    alt="Preview gambar sampul"
                    class="{{ $profile->cover_image ? '' : 'hidden' }} h-36 w-full rounded-xl object-cover"
                    data-preview-image
                >
                <p class="{{ $profile->cover_image ? 'hidden' : '' }} text-sm text-zinc-500" data-preview-placeholder>
                    Preview sampul akan tampil di sini.
                </p>
            </div>
        </div>

        <div class="md:col-span-2 flex flex-col-reverse gap-3 border-t border-white/10 pt-6 sm:flex-row sm:justify-between">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="admin-button admin-button-secondary">
                Lihat halaman publik ↗
            </a>

            <button type="submit" class="admin-button admin-button-primary" data-submit-button data-loading-text="Menyimpan...">
                <span data-button-label>Simpan Profil</span>
                <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
            </button>
        </div>
    </form>
@endsection
