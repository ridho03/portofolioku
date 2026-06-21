<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'professional_title' => ['required', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'biography' => ['nullable', 'string'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'public_email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:150'],
            'availability_status' => ['nullable', 'string', 'max:100'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:99'],
            'completed_projects' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'nama lengkap',
            'professional_title' => 'profesi atau bidang',
            'short_description' => 'deskripsi singkat',
            'biography' => 'biografi',
            'profile_photo' => 'foto profil',
            'cover_image' => 'gambar sampul',
            'public_email' => 'email publik',
            'phone' => 'nomor telepon',
            'whatsapp_number' => 'nomor WhatsApp',
            'location' => 'lokasi',
            'availability_status' => 'status ketersediaan',
            'years_experience' => 'tahun pengalaman',
            'completed_projects' => 'jumlah proyek selesai',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'email' => ':Attribute harus berupa alamat email yang valid.',
            'integer' => ':Attribute harus berupa bilangan bulat.',
            'min.numeric' => ':Attribute minimal :min.',
            'max.numeric' => ':Attribute maksimal :max.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'image' => ':Attribute harus berupa gambar yang valid.',
            'mimes' => 'Format :attribute harus JPG, JPEG, PNG, atau WebP.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'uploaded' => ':Attribute gagal diunggah. Pilih file kembali.',
        ];
    }
}
