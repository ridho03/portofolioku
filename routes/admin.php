<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CrudController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectImageController;
use App\Http\Controllers\Admin\ResumeController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        Route::resource('proyek', ProjectController::class)
            ->except('show')
            ->parameters(['proyek' => 'project'])
            ->names([
                'index' => 'projects.index',
                'create' => 'projects.create',
                'store' => 'projects.store',
                'edit' => 'projects.edit',
                'update' => 'projects.update',
                'destroy' => 'projects.destroy',
            ]);
        Route::put('/gambar-proyek/{projectImage}', [ProjectImageController::class, 'update'])
            ->name('project-images.update');
        Route::delete('/gambar-proyek/{projectImage}', [ProjectImageController::class, 'destroy'])
            ->name('project-images.destroy');

        Route::resource('artikel', ArticleController::class)
            ->except('show')
            ->parameters(['artikel' => 'article'])
            ->names([
                'index' => 'articles.index',
                'create' => 'articles.create',
                'store' => 'articles.store',
                'edit' => 'articles.edit',
                'update' => 'articles.update',
                'destroy' => 'articles.destroy',
            ]);

        Route::get('/pesan', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::post('/pesan/aksi-massal', [ContactMessageController::class, 'bulk'])->name('messages.bulk');
        Route::get('/pesan/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('/pesan/{message}', [ContactMessageController::class, 'update'])->name('messages.update');
        Route::delete('/pesan/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/cv', [ResumeController::class, 'index'])->name('resumes.index');
        Route::post('/cv', [ResumeController::class, 'store'])->name('resumes.store');
        Route::patch('/cv/{resume}/aktifkan', [ResumeController::class, 'activate'])->name('resumes.activate');
        Route::delete('/cv/{resume}', [ResumeController::class, 'destroy'])->name('resumes.destroy');

        Route::get('/pengaturan-website', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan-website', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/kelola/{module}', [CrudController::class, 'index'])->name('crud.index');
        Route::get('/kelola/{module}/tambah', [CrudController::class, 'create'])->name('crud.create');
        Route::post('/kelola/{module}', [CrudController::class, 'store'])->name('crud.store');
        Route::get('/kelola/{module}/{item}/edit', [CrudController::class, 'edit'])->name('crud.edit');
        Route::put('/kelola/{module}/{item}', [CrudController::class, 'update'])->name('crud.update');
        Route::delete('/kelola/{module}/{item}', [CrudController::class, 'destroy'])->name('crud.destroy');
    });
