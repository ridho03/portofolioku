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
            ->with('category')
            ->published()
            ->when($request->filled('q'), fn ($query) => $query->where(function ($subQuery) use ($request) {
                $term = '%'.$request->string('q')->trim().'%';
                $subQuery->where('title', 'like', $term)->orWhere('short_description', 'like', $term);
            }))
            ->when($request->filled('category'), fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category'))
            ))
            ->orderBy('sort_order')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('frontend.projects.index', [
            'projects' => $projects,
            'categories' => ProjectCategory::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load(['category', 'images']);

        $related = Project::query()
            ->published()
            ->where('id', '!=', $project->id)
            ->when($project->project_category_id, fn ($query) => $query->where('project_category_id', $project->project_category_id))
            ->limit(3)
            ->get();

        return view('frontend.projects.show', compact('project', 'related'));
    }
}
