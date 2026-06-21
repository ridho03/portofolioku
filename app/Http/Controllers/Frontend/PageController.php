<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Service;
use App\Models\SkillCategory;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('frontend.about', ['profile' => Profile::query()->first()]);
    }

    public function experiences(): View
    {
        return view('frontend.experiences', [
            'experiences' => Experience::query()->published()->orderBy('sort_order')->orderByDesc('start_date')->get(),
        ]);
    }

    public function educations(): View
    {
        return view('frontend.educations', [
            'educations' => Education::query()->published()->orderBy('sort_order')->orderByDesc('start_year')->get(),
        ]);
    }

    public function skills(): View
    {
        return view('frontend.skills', [
            'categories' => SkillCategory::query()
                ->with(['skills' => fn ($query) => $query->published()->orderBy('sort_order')])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function certificates(): View
    {
        return view('frontend.certificates', [
            'certificates' => Certificate::query()->published()->orderByDesc('issued_at')->paginate(12),
        ]);
    }

    public function services(): View
    {
        return view('frontend.services', [
            'services' => Service::query()->published()->orderBy('sort_order')->get(),
        ]);
    }
}
