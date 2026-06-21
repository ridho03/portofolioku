<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\VisitorLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'statistics' => [
                'projects' => Project::query()->count(),
                'articles' => Article::query()->count(),
                'certificates' => Certificate::query()->count(),
                'unreadMessages' => ContactMessage::query()->where('status', 'unread')->count(),
                'todayVisitors' => VisitorLog::query()->whereDate('visited_at', today())->distinct('visitor_hash')->count('visitor_hash'),
            ],
            'messages' => ContactMessage::query()->latest()->limit(5)->get(),
            'articles' => Article::query()->latest()->limit(5)->get(),
        ]);
    }
}
