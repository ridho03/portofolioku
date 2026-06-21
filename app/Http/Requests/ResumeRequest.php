<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResumeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'resume_file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'version' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul CV',
            'resume_file' => 'file CV',
            'version' => 'versi CV',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'mimes' => ':Attribute harus berformat PDF.',
            'max.file' => 'Ukuran :attribute maksimal 5 MB.',
            'uploaded' => ':Attribute gagal diunggah. Pilih file kembali.',
            'max.string' => ':Attribute maksimal :max karakter.',
        ];
    }
}
