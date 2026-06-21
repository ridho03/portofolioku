<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectImage;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectImageController extends Controller
{
    public function __construct(private readonly FileUploadService $uploads)
    {
    }

    public function update(Request $request, ProjectImage $projectImage): RedirectResponse
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_cover' => ['nullable', 'boolean'],
        ], [
            'caption.max' => 'Caption maksimal 255 karakter.',
            'alt_text.max' => 'Teks alternatif maksimal 255 karakter.',
            'sort_order.integer' => 'Urutan gambar harus berupa angka.',
            'sort_order.min' => 'Urutan gambar tidak boleh kurang dari 0.',
        ]);

        $data['sort_order'] = $request->filled('sort_order')
            ? (int) $request->input('sort_order')
            : 0;
        $data['is_cover'] = $request->boolean('is_cover');

        DB::transaction(function () use ($projectImage, $data): void {
            if ($data['is_cover']) {
                ProjectImage::query()
                    ->where('project_id', $projectImage->project_id)
                    ->where('id', '!=', $projectImage->getKey())
                    ->update(['is_cover' => false]);
            }

            $projectImage->update($data);
        });

        return back()->with('success', 'Informasi gambar galeri berhasil diperbarui.');
    }

    public function destroy(ProjectImage $projectImage): RedirectResponse
    {
        $path = $projectImage->image_path;
        $projectImage->delete();
        $this->uploads->delete($path);

        return back()->with('success', 'Gambar galeri berhasil dihapus.');
    }
}
