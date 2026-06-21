<?php

use App\Models\SkillCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengembalikan pengguna ke formulir ketika field wajib skill kosong', function (): void {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $category = SkillCategory::query()->create([
        'name' => 'Internet of Things',
        'description' => null,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($admin)
        ->from(route('admin.crud.create', 'skills'))
        ->post(route('admin.crud.store', 'skills'), [
            'skill_category_id' => $category->id,
            'name' => '',
            'proficiency_level' => 'advanced',
            'proficiency_percentage' => 80,
            'sort_order' => '',
            'is_published' => '1',
        ]);

    $response
        ->assertRedirect(route('admin.crud.create', 'skills'))
        ->assertSessionHasErrors(['name']);

    $this->assertDatabaseCount('skills', 0);
});

it('mengubah sort order kosong menjadi nol saat menyimpan skill', function (): void {
    $admin = User::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);

    $category = SkillCategory::query()->create([
        'name' => 'Internet of Things',
        'description' => null,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($admin)
        ->post(route('admin.crud.store', 'skills'), [
            'skill_category_id' => $category->id,
            'name' => 'MQTT',
            'proficiency_level' => 'advanced',
            'proficiency_percentage' => 85,
            'short_description' => 'Komunikasi publish-subscribe untuk sistem IoT.',
            'years_experience' => 2,
            'sort_order' => '',
            'is_featured' => '1',
            'is_published' => '1',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.crud.index', 'skills'));

    $this->assertDatabaseHas('skills', [
        'name' => 'MQTT',
        'sort_order' => 0,
        'is_featured' => 1,
        'is_published' => 1,
    ]);
});
