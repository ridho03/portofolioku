<?php

use App\Models\Article;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->withoutVite();
});

it('menampilkan detail proyek beserta galeri', function () {
    $project = Project::factory()->create([
        'title' => 'Sistem Monitoring IoT',
        'is_published' => true,
    ]);

    ProjectImage::query()->create([
        'project_id' => $project->id,
        'image_path' => 'projects/gallery/contoh.webp',
        'caption' => 'Dashboard monitoring',
        'alt_text' => 'Dashboard sistem monitoring IoT',
        'sort_order' => 0,
        'is_cover' => true,
    ]);

    $this->get(route('projects.show', $project))
        ->assertSuccessful()
        ->assertSee('Sistem Monitoring IoT')
        ->assertSee('Galeri Proyek')
        ->assertSee('Dashboard monitoring');
});

it('menampilkan waktu baca pada detail artikel', function () {
    $author = User::factory()->create();

    $article = Article::query()->create([
        'user_id' => $author->id,
        'title' => 'Mengenal MQTT untuk Sistem IoT',
        'excerpt' => 'Pengenalan komunikasi MQTT.',
        'content' => str_repeat('MQTT merupakan protokol komunikasi untuk perangkat IoT. ', 80),
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);

    $this->get(route('articles.show', $article))
        ->assertSuccessful()
        ->assertSee('Mengenal MQTT untuk Sistem IoT')
        ->assertSee('menit baca');
});

it('menampilkan pesan validasi kontak berbahasa Indonesia', function () {
    $this->post(route('contact.store'), [
        'name' => '',
        'email' => 'bukan-email',
        'phone' => 'nomor#tidak-valid',
        'subject' => '',
        'message' => 'pendek',
        'website' => '',
    ])
        ->assertSessionHasErrors([
            'name',
            'email',
            'phone',
            'subject',
            'message',
        ]);
});
