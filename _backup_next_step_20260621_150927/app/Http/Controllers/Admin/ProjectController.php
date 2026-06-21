<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private readonly FileUploadService $uploads)
    {
    }

    public function index(Request $request): View
    {
        $projects = Project::query()
            ->with('category')
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q')->trim().'%'))
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'project' => new Project([
                'project_status' => 'development',
                'is_published' => true,
            ]),
            'categories' => ProjectCategory::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);
        $data['thumbnail'] = $this->uploads->store($request->file('thumbnail'), 'projects/thumbnails');

        $project = Project::query()->create($data);
        $this->storeGallery($request, $project);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('admin.projects.edit', [
            'project' => $project,
            'categories' => ProjectCategory::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $this->prepareData($request);
        $data['thumbnail'] = $this->uploads->replace(
            $request->file('thumbnail'),
            $project->thumbnail,
            'projects/thumbnails'
        );

        $project->update($data);
        $this->storeGallery($request, $project);

        return back()->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->uploads->delete($project->thumbnail);

        foreach ($project->images as $image) {
            $this->uploads->delete($image->image_path);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    private function prepareData(ProjectRequest $request): array
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['gallery_images']);

        $data['technologies'] = collect(explode(',', (string) ($data['technologies'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        return $data;
    }

    private function storeGallery(ProjectRequest $request, Project $project): void
    {
        foreach ($request->file('gallery_images', []) as $index => $file) {
            $path = $this->uploads->store($file, 'projects/gallery');

            ProjectImage::query()->create([
                'project_id' => $project->id,
                'image_path' => $path,
                'alt_text' => $project->title,
                'sort_order' => $project->images()->count() + $index,
            ]);
        }
    }
}
