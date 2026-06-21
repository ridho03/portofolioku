<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Resume;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.frontend', function ($view): void {
            try {
                $view->with([
                    'siteProfile' => Profile::query()->first(),
                    'siteSocialLinks' => SocialLink::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get(),
                    'activeResume' => Resume::query()
                        ->where('is_active', true)
                        ->latest()
                        ->first(),
                    'siteSettings' => Setting::query()
                        ->where('is_public', true)
                        ->pluck('value', 'key'),
                ]);
            } catch (Throwable) {
                $view->with([
                    'siteProfile' => null,
                    'siteSocialLinks' => collect(),
                    'activeResume' => null,
                    'siteSettings' => collect(),
                ]);
            }
        });

        View::composer('layouts.admin', function ($view): void {
            try {
                $view->with(
                    'adminUnreadMessages',
                    ContactMessage::query()->where('status', 'unread')->count()
                );
            } catch (Throwable) {
                $view->with('adminUnreadMessages', 0);
            }
        });
    }
}
