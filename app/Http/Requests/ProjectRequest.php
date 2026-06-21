<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'project_category_id' => ['nullable', 'exists:project_categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'short_description' => ['required', 'string', 'max:2000'],
            'full_description' => ['nullable', 'string'],
            'technologies' => ['nullable', 'string', 'max:1000'],
            'project_year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'project_status' => ['required', 'in:prototype,development,completed,maintenance'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery_images' => ['nullable', 'array', 'max:10'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'demo_url' => ['nullable', 'url:http,https', 'max:255'],
            'repository_url' => ['nullable', 'url:http,https', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'is_published' => $this->boolean('is_published'),
            'sort_order' => $this->filled('sort_order')
                ? (int) $this->input('sort_order')
                : 0,
        ]);
    }

    public function attributes(): array
    {
        return [
            'project_category_id' => 'kategori proyek',
            'title' => 'judul proyek',
            'short_description' => 'deskripsi singkat',
            'full_description' => 'deskripsi lengkap',
            'technologies' => 'teknologi',
            'project_year' => 'tahun proyek',
            'project_status' => 'status proyek',
            'thumbnail' => 'thumbnail',
            'gallery_images' => 'galeri gambar',
            'gallery_images.*' => 'gambar galeri',
            'demo_url' => 'link demo',
            'repository_url' => 'link repository',
            'client_name' => 'nama klien',
            'sort_order' => 'urutan tampilan',
            'meta_title' => 'meta title',
            'meta_description' => 'meta description',
            'published_at' => 'tanggal publikasi',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'integer' => ':Attribute harus berupa bilangan bulat.',
            'min.numeric' => ':Attribute minimal :min.',
            'max.numeric' => ':Attribute maksimal :max.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'url' => ':Attribute harus berupa URL yang valid.',
            'exists' => ':Attribute yang dipilih tidak tersedia.',
            'in' => ':Attribute yang dipilih tidak valid.',
            'image' => ':Attribute harus berupa gambar yang valid.',
            'mimes' => 'Format :attribute harus JPG, JPEG, PNG, atau WebP.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'uploaded' => ':Attribute gagal diunggah. Pilih file kembali.',
            'gallery_images.max' => 'Maksimal 10 gambar galeri dalam satu kali upload.',
        ];
    }
}
