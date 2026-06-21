<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()
            ->view('frontend.sitemap', [
                'projects' => Project::query()->published()->latest('updated_at')->get(),
                'articles' => Article::query()->published()->latest('updated_at')->get(),
            ])
            ->header('Content-Type', 'application/xml');
    }
}
