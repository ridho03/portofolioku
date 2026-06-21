<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectImage;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;

class ProjectImageController extends Controller
{
    public function __construct(private readonly FileUploadService $uploads)
    {
    }

    public function destroy(ProjectImage $projectImage): RedirectResponse
    {
        $this->uploads->delete($projectImage->image_path);
        $projectImage->delete();

        return back()->with('success', 'Gambar galeri berhasil dihapus.');
    }
}
