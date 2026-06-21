<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'article_category_id' => ['nullable', 'exists:article_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:2000'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'in:draft,published,archived'],
            'is_featured' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_featured' => $this->boolean('is_featured')]);
    }

    public function attributes(): array
    {
        return [
            'article_category_id' => 'kategori artikel',
            'title' => 'judul artikel',
            'excerpt' => 'ringkasan',
            'content' => 'konten artikel',
            'thumbnail' => 'thumbnail',
            'status' => 'status artikel',
            'published_at' => 'tanggal publikasi',
            'meta_title' => 'meta title',
            'meta_description' => 'meta description',
            'meta_keywords' => 'meta keywords',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'exists' => ':Attribute yang dipilih tidak tersedia.',
            'in' => ':Attribute yang dipilih tidak valid.',
            'image' => ':Attribute harus berupa gambar yang valid.',
            'mimes' => 'Format :attribute harus JPG, JPEG, PNG, atau WebP.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'uploaded' => ':Attribute gagal diunggah. Pilih file kembali.',
        ];
    }
}
