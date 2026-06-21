@extends('layouts.admin')

@section('title', ($item ? 'Edit ' : 'Tambah ').$config['title'])

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.crud.index', $module) }}" class="admin-back-link">
            <span aria-hidden="true">←</span>
            <span>Kembali ke {{ $config['title'] }}</span>
        </a>

        <h1 class="mt-3 text-3xl font-bold text-white">
            {{ $item ? 'Edit' : 'Tambah' }} {{ $config['title'] }}
        </h1>

        <p class="mt-2 text-sm text-zinc-400">
            Kolom bertanda <span class="text-red-400">*</span> wajib diisi.
        </p>
    </div>

    <form
        action="{{ $item ? route('admin.crud.update', [$module, $item->id]) : route('admin.crud.store', $module) }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form-grid"
        data-loading-form
        novalidate
    >
        @csrf
        @if ($item)
            @method('PUT')
        @endif

        @foreach ($config['fields'] as $name => $field)
            @php
                $type = $field['type'] ?? 'text';
                $rules = $field['rules'] ?? [];
                $required = in_array('required', $rules, true);
                $defaultValue = $name === 'sort_order' ? 0 : null;
                $value = old($name, $item?->{$name} ?? $defaultValue);

                if ($value instanceof \Illuminate\Support\Carbon) {
                    $value = in_array($type, ['date', 'datetime-local'], true)
                        ? ($type === 'date'
                            ? $value->format('Y-m-d')
                            : $value->format('Y-m-d\TH:i'))
                        : $value;
                }

                $wide = in_array($type, ['textarea', 'file'], true);
                $hasError = $errors->has($name);
                $fieldClass = $hasError ? 'admin-field-control is-invalid' : 'admin-field-control';
                $inputId = 'field-'.$name;
                $errorId = $name.'-error';
                $isImage = in_array('image', $rules, true);
                $accept = $field['accept'] ?? ($isImage ? 'image/jpeg,image/png,image/webp' : null);
            @endphp

            <div class="admin-field {{ $wide ? 'md:col-span-2' : '' }}">
                @if ($type !== 'checkbox')
                    <label for="{{ $inputId }}" class="admin-field-label">
                        {{ $field['label'] }}
                        @if ($required)
                            <span class="text-red-400" aria-hidden="true">*</span>
                            <span class="sr-only">wajib</span>
                        @endif
                    </label>
                @endif

                @if ($type === 'textarea')
                    <textarea
                        id="{{ $inputId }}"
                        name="{{ $name }}"
                        rows="5"
                        class="{{ $fieldClass }} min-h-36 resize-y"
                        @required($required)
                        @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
                    >{{ $value }}</textarea>

                @elseif ($type === 'select')
                    <select
                        id="{{ $inputId }}"
                        name="{{ $name }}"
                        class="{{ $fieldClass }}"
                        @required($required)
                        @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
                    >
                        <option value="">Pilih {{ mb_strtolower($field['label']) }}</option>
                        @foreach ($field['options'] as $optionValue => $optionLabel)
                            <option
                                value="{{ $optionValue }}"
                                @selected((string) $value === (string) $optionValue)
                            >
                                {{ $optionLabel }}
                            </option>
                        @endforeach
                    </select>

                @elseif ($type === 'select_relation')
                    <select
                        id="{{ $inputId }}"
                        name="{{ $name }}"
                        class="{{ $fieldClass }}"
                        @required($required)
                        @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
                    >
                        <option value="">Pilih {{ mb_strtolower($field['label']) }}</option>
                        @foreach ($options[$name] as $option)
                            <option
                                value="{{ $option->id }}"
                                @selected((string) $value === (string) $option->id)
                            >
                                {{ $option->{$field['option_label']} }}
                            </option>
                        @endforeach
                    </select>

                @elseif ($type === 'checkbox')
                    <label for="{{ $inputId }}" class="admin-checkbox-card">
                        <input
                            id="{{ $inputId }}"
                            type="checkbox"
                            name="{{ $name }}"
                            value="1"
                            @checked(old($name, $item?->{$name} ?? false))
                        >
                        <span>
                            <span class="block font-medium text-white">{{ $field['label'] }}</span>
                            <span class="mt-1 block text-xs text-zinc-500">Aktifkan pilihan ini bila diperlukan.</span>
                        </span>
                    </label>

                @elseif ($type === 'file')
                    <div class="admin-file-field">
                        <input
                            id="{{ $inputId }}"
                            type="file"
                            name="{{ $name }}"
                            class="{{ $fieldClass }} file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-zinc-950 hover:file:bg-cyan-300"
                            @if ($accept) accept="{{ $accept }}" @endif
                            @required($required && ! $item)
                            @if ($isImage) data-image-input data-preview-target="preview-{{ $name }}" @endif
                            @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
                        >

                        @if ($isImage)
                            <div class="mt-3 overflow-hidden rounded-xl border border-white/10 bg-zinc-950/60 p-3">
                                <img
                                    id="preview-{{ $name }}"
                                    src="{{ $item?->{$name} ? asset('storage/'.$item->{$name}) : '' }}"
                                    alt="Preview {{ mb_strtolower($field['label']) }}"
                                    class="{{ $item?->{$name} ? '' : 'hidden' }} max-h-56 w-full rounded-lg object-contain"
                                    data-preview-image
                                >
                                <p class="preview-placeholder {{ $item?->{$name} ? 'hidden' : '' }} text-sm text-zinc-500" data-preview-placeholder>
                                    Preview gambar akan tampil di sini.
                                </p>
                            </div>
                        @elseif ($item?->{$name})
                            <a
                                href="{{ asset('storage/'.$item->{$name}) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-2 inline-flex text-sm text-cyan-400 hover:text-cyan-300"
                            >
                                Lihat file saat ini ↗
                            </a>
                        @endif
                    </div>

                @else
                    <input
                        id="{{ $inputId }}"
                        type="{{ $type }}"
                        name="{{ $name }}"
                        value="{{ $value }}"
                        @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                        @if ($type === 'number' && $name === 'sort_order') min="0" @endif
                        class="{{ $fieldClass }}"
                        @required($required)
                        @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
                    >
                @endif

                <x-field-error :name="$name" />
            </div>
        @endforeach

        <div class="md:col-span-2 flex flex-col-reverse gap-3 border-t border-white/10 pt-6 sm:flex-row sm:justify-end">
            <a
                href="{{ route('admin.crud.index', $module) }}"
                class="admin-button admin-button-secondary"
            >
                Batal
            </a>

            <button
                type="submit"
                class="admin-button admin-button-primary"
                data-submit-button
                data-loading-text="Menyimpan..."
            >
                <span data-button-label>Simpan</span>
                <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
            </button>
        </div>
    </form>
@endsection
