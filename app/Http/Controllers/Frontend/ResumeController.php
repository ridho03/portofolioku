<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResumeController extends Controller
{
    public function show(): Response|BinaryFileResponse
    {
        $resume = Resume::query()->where('is_active', true)->latest()->firstOrFail();

        abort_unless(Storage::disk('public')->exists($resume->file_path), 404);

        return response()->file(Storage::disk('public')->path($resume->file_path));
    }

    public function download(): BinaryFileResponse
    {
        $resume = Resume::query()->where('is_active', true)->latest()->firstOrFail();

        abort_unless(Storage::disk('public')->exists($resume->file_path), 404);

        $resume->increment('download_count');

        return response()->download(
            Storage::disk('public')->path($resume->file_path),
            $resume->original_filename
        );
    }
}
