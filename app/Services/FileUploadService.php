<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    public function store(?UploadedFile $file, string $directory): ?string
    {
        return $file?->store($directory, 'public');
    }

    public function replace(
        ?UploadedFile $file,
        ?string $oldPath,
        string $directory
    ): ?string {
        if (! $file) {
            return $oldPath;
        }

        $this->delete($oldPath);

        return $this->store($file, $directory);
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
