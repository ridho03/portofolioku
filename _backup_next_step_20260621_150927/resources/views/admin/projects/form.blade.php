@php
    $fieldClass = fn (string $name) => 'admin-field-control '.($errors->has($name) ? 'is-invalid' : '');
@endphp

<div class="grid gap-6 md:grid-cols-2 md:col-span-2">
    <div class="admin-field md:col-span-2">
        <label for="project-title" class="admin-field-label">Judul <span class="text-red-400">*</span></label>
        <input id="project-title" name="title" required value="{{ old('title', $project->title) }}" class="{{ $fieldClass('title') }}" @if($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif>
        <x-field-error name="title" />
    </div>

    <div class="admin-field">
        <label for="project-category" class="admin-field-label">Kategori</label>
        <select id="project-category" name="project_category_id" class="{{ $fieldClass('project_category_id') }}" @if($errors->has('project_category_id')) aria-invalid="true" aria-describedby="project_category_id-error" @endif>
            <option value="">Tanpa kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('project_category_id', $project->project_category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <x-field-error name="project_category_id" />
    </div>

    <div class="admin-field">
        <label for="project-year" class="admin-field-label">Tahun</label>
        <input id="project-year" type="number" name="project_year" min="1950" max="2100" value="{{ old('project_year', $project->project_year) }}" class="{{ $fieldClass('project_year') }}" @if($errors->has('project_year')) aria-invalid="true" aria-describedby="project_year-error" @endif>
        <x-field-error name="project_year" />
    </div>

    <div class="admin-field md:col-span-2">
        <label for="project-short-description" class="admin-field-label">Deskripsi Singkat <span class="text-red-400">*</span></label>
        <textarea id="project-short-description" name="short_description" required rows="3" class="{{ $fieldClass('short_description') }} min-h-28 resize-y" @if($errors->has('short_description')) aria-invalid="true" aria-describedby="short_description-error" @endif>{{ old('short_description', $project->short_description) }}</textarea>
        <x-field-error name="short_description" />
    </div>

    <div class="admin-field md:col-span-2">
        <label for="project-full-description" class="admin-field-label">Deskripsi Lengkap</label>
        <textarea id="project-full-description" name="full_description" rows="10" class="{{ $fieldClass('full_description') }} min-h-64 resize-y" @if($errors->has('full_description')) aria-invalid="true" aria-describedby="full_description-error" @endif>{{ old('full_description', $project->full_description) }}</textarea>
        <x-field-error name="full_description" />
    </div>

    <div class="admin-field">
        <label for="project-technologies" class="admin-field-label">Teknologi <span class="font-normal text-zinc-500">(pisahkan koma)</span></label>
        <input id="project-technologies" name="technologies" value="{{ old('technologies', is_array($project->technologies) ? implode(', ', $project->technologies) : $project->technologies) }}" class="{{ $fieldClass('technologies') }}" @if($errors->has('technologies')) aria-invalid="true" aria-describedby="technologies-error" @endif>
        <x-field-error name="technologies" />
    </div>

    <div class="admin-field">
        <label for="project-status" class="admin-field-label">Status <span class="text-red-400">*</span></label>
        <select id="project-status" name="project_status" required class="{{ $fieldClass('project_status') }}" @if($errors->has('project_status')) aria-invalid="true" aria-describedby="project_status-error" @endif>
            @foreach (['prototype' => 'Prototipe', 'development' => 'Pengembangan', 'completed' => 'Selesai', 'maintenance' => 'Pemeliharaan'] as $key => $label)
                <option value="{{ $key }}" @selected(old('project_status', $project->project_status) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <x-field-error name="project_status" />
    </div>

    @foreach ([
        ['name' => 'demo_url', 'label' => 'Link Demo', 'type' => 'url'],
        ['name' => 'repository_url', 'label' => 'Repository GitHub', 'type' => 'url'],
        ['name' => 'client_name', 'label' => 'Nama Klien', 'type' => 'text'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'meta_title', 'label' => 'Meta Title', 'type' => 'text'],
    ] as $field)
        <div class="admin-field">
            <label for="project-{{ $field['name'] }}" class="admin-field-label">{{ $field['label'] }}</label>
            <input
                id="project-{{ $field['name'] }}"
                type="{{ $field['type'] }}"
                name="{{ $field['name'] }}"
                @if($field['name'] === 'sort_order') min="0" @endif
                value="{{ old($field['name'], $project->{$field['name']} ?? ($field['name'] === 'sort_order' ? 0 : null)) }}"
                class="{{ $fieldClass($field['name']) }}"
                @if($errors->has($field['name'])) aria-invalid="true" aria-describedby="{{ $field['name'] }}-error" @endif
            >
            <x-field-error :name="$field['name']" />
        </div>
    @endforeach

    <div class="admin-field">
        <label for="project-published-at" class="admin-field-label">Tanggal Publikasi</label>
        <input id="project-published-at" type="datetime-local" name="published_at" value="{{ old('published_at', $project->published_at?->format('Y-m-d\TH:i')) }}" class="{{ $fieldClass('published_at') }}" @if($errors->has('published_at')) aria-invalid="true" aria-describedby="published_at-error" @endif>
        <x-field-error name="published_at" />
    </div>

    <div class="admin-field md:col-span-2">
        <label for="project-meta-description" class="admin-field-label">Meta Description</label>
        <textarea id="project-meta-description" name="meta_description" rows="2" class="{{ $fieldClass('meta_description') }} resize-y" @if($errors->has('meta_description')) aria-invalid="true" aria-describedby="meta_description-error" @endif>{{ old('meta_description', $project->meta_description) }}</textarea>
        <x-field-error name="meta_description" />
    </div>

    <div class="admin-field">
        <label for="project-thumbnail" class="admin-field-label">Thumbnail</label>
        <input id="project-thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="{{ $fieldClass('thumbnail') }} file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-zinc-950" data-image-input data-preview-target="preview-project-thumbnail" @if($errors->has('thumbnail')) aria-invalid="true" aria-describedby="thumbnail-error" @endif>
        <x-field-error name="thumbnail" />
        <div class="mt-3 overflow-hidden rounded-xl border border-white/10 bg-zinc-950/60 p-3">
            <img id="preview-project-thumbnail" src="{{ $project->thumbnail ? asset('storage/'.$project->thumbnail) : '' }}" alt="Preview thumbnail" class="{{ $project->thumbnail ? '' : 'hidden' }} h-40 w-full rounded-lg object-cover" data-preview-image>
            <p class="{{ $project->thumbnail ? 'hidden' : '' }} text-sm text-zinc-500" data-preview-placeholder>Preview thumbnail akan tampil di sini.</p>
        </div>
    </div>

    <div class="admin-field">
        <label for="project-gallery" class="admin-field-label">Tambah Galeri <span class="font-normal text-zinc-500">(maks. 10 gambar)</span></label>
        <input id="project-gallery" type="file" name="gallery_images[]" multiple accept="image/jpeg,image/png,image/webp" class="{{ $fieldClass('gallery_images') }} file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-zinc-950" @if($errors->has('gallery_images')) aria-invalid="true" aria-describedby="gallery_images-error" @endif>
        <x-field-error name="gallery_images" />
        <x-field-error name="gallery_images.0" />
    </div>

    <label class="admin-checkbox-card">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
        <span><span class="block font-medium text-white">Proyek unggulan</span><span class="mt-1 block text-xs text-zinc-500">Tampilkan pada bagian utama beranda.</span></span>
    </label>

    <label class="admin-checkbox-card">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->exists ? $project->is_published : true))>
        <span><span class="block font-medium text-white">Publikasikan</span><span class="mt-1 block text-xs text-zinc-500">Izinkan pengunjung melihat proyek.</span></span>
    </label>
</div>

@if ($project->exists && $project->images->isNotEmpty())
    <div class="mt-8 md:col-span-2">
        <h2 class="mb-4 font-bold text-white">Galeri Saat Ini</h2>
        <div class="grid gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($project->images as $image)
                <div class="overflow-hidden rounded-xl border border-white/10 bg-zinc-950/60">
                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->alt_text }}" class="h-32 w-full object-cover">
                    <form action="{{ route('admin.project-images.destroy', $image) }}" method="POST" class="p-2" data-confirm-form data-confirm-message="Hapus gambar ini?">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-semibold text-red-400 hover:text-red-300" type="submit">Hapus gambar</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="md:col-span-2 flex justify-end border-t border-white/10 pt-6">
    <button class="admin-button admin-button-primary" type="submit" data-submit-button data-loading-text="Menyimpan...">
        <span data-button-label>Simpan Proyek</span>
        <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
    </button>
</div>
