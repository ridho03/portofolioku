<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResumeRequest;
use App\Models\Resume;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function __construct(private readonly FileUploadService $uploads)
    {
    }

    public function index(): View
    {
        return view('admin.resumes.index', [
            'resumes' => Resume::query()->latest()->get(),
        ]);
    }

    public function store(ResumeRequest $request): RedirectResponse
    {
        $file = $request->file('resume_file');

        if ($request->boolean('is_active')) {
            Resume::query()->update(['is_active' => false]);
        }

        Resume::query()->create([
            'title' => $request->string('title'),
            'file_path' => $this->uploads->store($file, 'resumes'),
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'version' => $request->string('version')->toString() ?: null,
            'is_active' => $request->boolean('is_active'),
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'CV berhasil diunggah.');
    }

    public function activate(Resume $resume): RedirectResponse
    {
        Resume::query()->update(['is_active' => false]);
        $resume->update(['is_active' => true]);

        return back()->with('success', 'CV aktif berhasil diganti.');
    }

    public function destroy(Resume $resume): RedirectResponse
    {
        $this->uploads->delete($resume->file_path);
        $resume->delete();

        return back()->with('success', 'CV berhasil dihapus.');
    }
}
