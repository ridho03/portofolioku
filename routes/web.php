<?php

use App\Http\Controllers\Frontend\ArticleController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\ResumeController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

Route::middleware('visitor')->group(function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/tentang', [PageController::class, 'about'])->name('about');
    Route::get('/pengalaman', [PageController::class, 'experiences'])->name('experiences');
    Route::get('/pendidikan', [PageController::class, 'educations'])->name('educations');
    Route::get('/skills', [PageController::class, 'skills'])->name('skills');
    Route::get('/sertifikat', [PageController::class, 'certificates'])->name('certificates');
    Route::get('/layanan', [PageController::class, 'services'])->name('services');

    Route::get('/proyek', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/proyek/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/artikel/{article}', [ArticleController::class, 'show'])->name('articles.show');

    Route::get('/kontak', [ContactController::class, 'create'])->name('contact');

    Route::get('/cv', [ResumeController::class, 'show'])
        ->middleware('throttle:30,1')
        ->name('resume.show');
    Route::get('/cv/download', [ResumeController::class, 'download'])
        ->middleware('throttle:15,1')
        ->name('resume.download');

    Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
});

Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth')->name('dashboard');

require __DIR__.'/admin.php';
require __DIR__.'/settings.php';
