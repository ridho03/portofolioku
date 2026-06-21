@php
    $fieldClass = fn (string $name) => 'admin-field-control '.($errors->has($name) ? 'is-invalid' : '');
@endphp

<div class="grid gap-6 md:grid-cols-2 md:col-span-2">
    <div class="admin-field md:col-span-2">
        <label for="article-title" class="admin-field-label">Judul <span class="text-red-400">*</span></label>
        <input id="article-title" name="title" required value="{{ old('title', $article->title) }}" class="{{ $fieldClass('title') }}" @if($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif>
        <x-field-error name="title" />
    </div>

    <div class="admin-field">
        <label for="article-category" class="admin-field-label">Kategori</label>
        <select id="article-category" name="article_category_id" class="{{ $fieldClass('article_category_id') }}" @if($errors->has('article_category_id')) aria-invalid="true" aria-describedby="article_category_id-error" @endif>
            <option value="">Tanpa kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('article_category_id', $article->article_category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <x-field-error name="article_category_id" />
    </div>

    <div class="admin-field">
        <label for="article-status" class="admin-field-label">Status <span class="text-red-400">*</span></label>
        <select id="article-status" name="status" required class="{{ $fieldClass('status') }}" @if($errors->has('status')) aria-invalid="true" aria-describedby="status-error" @endif>
            @foreach (['draft' => 'Draft', 'published' => 'Terbit', 'archived' => 'Arsip'] as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $article->status) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <x-field-error name="status" />
    </div>

    <div class="admin-field md:col-span-2">
        <label for="article-excerpt" class="admin-field-label">Ringkasan</label>
        <textarea id="article-excerpt" name="excerpt" rows="3" class="{{ $fieldClass('excerpt') }} min-h-28 resize-y" @if($errors->has('excerpt')) aria-invalid="true" aria-describedby="excerpt-error" @endif>{{ old('excerpt', $article->excerpt) }}</textarea>
        <x-field-error name="excerpt" />
    </div>

    <div class="admin-field md:col-span-2">
        <label for="article-content" class="admin-field-label">Konten <span class="text-red-400">*</span></label>
        <textarea id="article-content" name="content" required rows="18" class="{{ $fieldClass('content') }} min-h-96 resize-y font-mono text-sm" @if($errors->has('content')) aria-invalid="true" aria-describedby="content-error" @endif>{{ old('content', $article->content) }}</textarea>
        <p class="text-xs text-zinc-500">Tulis teks biasa atau HTML yang aman. Konten administrator tepercaya akan dirender pada halaman publik.</p>
        <x-field-error name="content" />
    </div>

    <div class="admin-field">
        <label for="article-thumbnail" class="admin-field-label">Thumbnail</label>
        <input id="article-thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="{{ $fieldClass('thumbnail') }} file:mr-4 file:rounded-lg file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-zinc-950" data-image-input data-preview-target="preview-article-thumbnail" @if($errors->has('thumbnail')) aria-invalid="true" aria-describedby="thumbnail-error" @endif>
        <x-field-error name="thumbnail" />
        <div class="mt-3 overflow-hidden rounded-xl border border-white/10 bg-zinc-950/60 p-3">
            <img id="preview-article-thumbnail" src="{{ $article->thumbnail ? asset('storage/'.$article->thumbnail) : '' }}" alt="Preview thumbnail artikel" class="{{ $article->thumbnail ? '' : 'hidden' }} h-40 w-full rounded-lg object-cover" data-preview-image>
            <p class="{{ $article->thumbnail ? 'hidden' : '' }} text-sm text-zinc-500" data-preview-placeholder>Preview thumbnail akan tampil di sini.</p>
        </div>
    </div>

    <div class="admin-field">
        <label for="article-published-at" class="admin-field-label">Tanggal Publikasi</label>
        <input id="article-published-at" type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="{{ $fieldClass('published_at') }}" @if($errors->has('published_at')) aria-invalid="true" aria-describedby="published_at-error" @endif>
        <x-field-error name="published_at" />
    </div>

    <label class="admin-checkbox-card">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))>
        <span><span class="block font-medium text-white">Artikel unggulan</span><span class="mt-1 block text-xs text-zinc-500">Tampilkan artikel pada bagian utama.</span></span>
    </label>

    <div></div>

    @foreach ([
        ['name' => 'meta_title', 'label' => 'Meta Title'],
        ['name' => 'meta_keywords', 'label' => 'Meta Keywords'],
    ] as $field)
        <div class="admin-field">
            <label for="article-{{ $field['name'] }}" class="admin-field-label">{{ $field['label'] }}</label>
            <input id="article-{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name'], $article->{$field['name']}) }}" class="{{ $fieldClass($field['name']) }}" @if($errors->has($field['name'])) aria-invalid="true" aria-describedby="{{ $field['name'] }}-error" @endif>
            <x-field-error :name="$field['name']" />
        </div>
    @endforeach

    <div class="admin-field md:col-span-2">
        <label for="article-meta-description" class="admin-field-label">Meta Description</label>
        <textarea id="article-meta-description" name="meta_description" rows="2" class="{{ $fieldClass('meta_description') }} resize-y" @if($errors->has('meta_description')) aria-invalid="true" aria-describedby="meta_description-error" @endif>{{ old('meta_description', $article->meta_description) }}</textarea>
        <x-field-error name="meta_description" />
    </div>
</div>

<div class="md:col-span-2 flex justify-end border-t border-white/10 pt-6">
    <button class="admin-button admin-button-primary" type="submit" data-submit-button data-loading-text="Menyimpan...">
        <span data-button-label>Simpan Artikel</span>
        <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
    </button>
</div>
