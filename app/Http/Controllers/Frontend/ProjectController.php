<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->with(['category', 'images'])
            ->published()
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->trim().'%';

                $query->where(function ($subQuery) use ($term): void {
                    $subQuery
                        ->where('title', 'like', $term)
                        ->orWhere('short_description', 'like', $term)
                        ->orWhere('full_description', 'like', $term);
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category'))
            ))
            ->orderBy('sort_order')
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.projects.index', [
            'projects' => $projects,
            'categories' => ProjectCategory::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load(['category', 'images']);

        $related = Project::query()
            ->with('category')
            ->published()
            ->where('id', '!=', $project->getKey())
            ->when(
                $project->project_category_id,
                fn ($query) => $query->where('project_category_id', $project->project_category_id)
            )
            ->orderBy('sort_order')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $previousProject = Project::query()
            ->published()
            ->where('id', '<', $project->id)
            ->latest('id')
            ->first();

        $nextProject = Project::query()
            ->published()
            ->where('id', '>', $project->id)
            ->oldest('id')
            ->first();

        $coverImage = $project->images->firstWhere('is_cover', true)
            ?? $project->images->first();

        return view('frontend.projects.show', compact(
            'project',
            'related',
            'previousProject',
            'nextProject',
            'coverImage'
        ));
    }
}
