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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class ProjectController extends Controller
{
    public function __construct(private readonly FileUploadService $uploads)
    {
    }

    public function index(Request $request): View
    {
        $projects = Project::query()
            ->with('category')
            ->when(
                $request->filled('q'),
                fn ($query) => $query->where(
                    'title',
                    'like',
                    '%'.$request->string('q')->trim().'%'
                )
            )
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
                'sort_order' => 0,
            ]),
            'categories' => ProjectCategory::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $thumbnailPath = null;
        $galleryPaths = [];

        try {
            $data = $this->prepareData($request);
            $thumbnailPath = $this->uploads->store(
                $request->file('thumbnail'),
                'projects/thumbnails'
            );
            $data['thumbnail'] = $thumbnailPath;

            $project = DB::transaction(function () use ($request, $data, &$galleryPaths): Project {
                $createdProject = Project::query()->create($data);
                $galleryPaths = $this->storeGallery($request, $createdProject);

                return $createdProject;
            });

            return redirect()
                ->route('admin.projects.edit', $project)
                ->with('success', 'Proyek berhasil ditambahkan.');
        } catch (Throwable $exception) {
            $this->uploads->delete($thumbnailPath);

            foreach ($galleryPaths as $path) {
                $this->uploads->delete($path);
            }

            Log::error('Gagal menambahkan proyek.', [
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Proyek gagal disimpan. Periksa data lalu coba kembali.');
        }
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('admin.projects.edit', [
            'project' => $project,
            'categories' => ProjectCategory::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        try {
            $data = $this->prepareData($request);
            $data['thumbnail'] = $this->uploads->replace(
                $request->file('thumbnail'),
                $project->thumbnail,
                'projects/thumbnails'
            );

            $project->update($data);
            $this->storeGallery($request, $project);

            return back()->with('success', 'Proyek berhasil diperbarui.');
        } catch (Throwable $exception) {
            Log::error('Gagal memperbarui proyek.', [
                'project_id' => $project->id,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Proyek gagal diperbarui. Periksa data lalu coba kembali.');
        }
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->load('images');
        $thumbnail = $project->thumbnail;
        $galleryPaths = $project->images->pluck('image_path')->all();

        $project->delete();
        $this->uploads->delete($thumbnail);

        foreach ($galleryPaths as $path) {
            $this->uploads->delete($path);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    private function prepareData(ProjectRequest $request): array
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['gallery_images']);

        $data['technologies'] = collect(
            explode(',', (string) ($data['technologies'] ?? ''))
        )
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique(fn ($item) => mb_strtolower($item))
            ->values()
            ->all();

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    /**
     * @return array<int, string>
     */
    private function storeGallery(ProjectRequest $request, Project $project): array
    {
        $storedPaths = [];
        $nextOrder = ((int) $project->images()->max('sort_order')) + 1;

        foreach ($request->file('gallery_images', []) as $index => $file) {
            $path = $this->uploads->store($file, 'projects/gallery');

            if (! $path) {
                continue;
            }

            $storedPaths[] = $path;

            ProjectImage::query()->create([
                'project_id' => $project->id,
                'image_path' => $path,
                'alt_text' => $project->title,
                'sort_order' => $nextOrder + $index,
                'is_cover' => ! $project->thumbnail
                    && ! $project->images()->where('is_cover', true)->exists()
                    && $index === 0,
            ]);
        }

        return $storedPaths;
    }
}
