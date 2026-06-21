<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama portofolio.
     */
    public function __invoke(): View
    {
        $profile = Profile::query()->first();

        $experiences = Experience::query()
            ->published()
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $skills = Skill::query()
            ->with('category')
            ->published()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $projects = Project::query()
            ->with('category')
            ->published()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $certificates = Certificate::query()
            ->published()
            ->orderByDesc('issued_at')
            ->limit(4)
            ->get();

        $services = Service::query()
            ->published()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $articles = Article::query()
            ->with('category')
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $activeResume = Resume::query()
            ->where('is_active', true)
            ->latest()
            ->first();

        $siteSocialLinks = SocialLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.home', compact(
            'profile',
            'experiences',
            'skills',
            'projects',
            'certificates',
            'services',
            'articles',
            'activeResume',
            'siteSocialLinks'
        ));
    }
}
