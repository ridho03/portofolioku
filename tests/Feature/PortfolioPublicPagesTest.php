<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\Article;
use App\Models\Project;

uses(RefreshDatabase::class);

it('menampilkan halaman publik utama', function () {
    $this->get('/')->assertSuccessful();
    $this->get('/tentang')->assertSuccessful();
    $this->get('/proyek')->assertSuccessful();
    $this->get('/artikel')->assertSuccessful();
    $this->get('/kontak')->assertSuccessful();
});

it('menampilkan detail proyek yang dipublikasikan', function () {
    $project = Project::factory()->create(['is_published' => true]);

    $this->get(route('projects.show', $project))->assertSuccessful();
});

it('menolak proyek yang tidak dipublikasikan', function () {
    $project = Project::factory()->create(['is_published' => false]);

    $this->get(route('projects.show', $project))->assertNotFound();
});
