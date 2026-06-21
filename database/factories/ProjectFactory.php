<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'short_description' => fake()->paragraph(),
            'full_description' => fake()->paragraphs(3, true),
            'technologies' => ['Laravel', 'MySQL'],
            'project_year' => now()->year,
            'project_status' => 'completed',
            'is_featured' => false,
            'is_published' => true,
            'sort_order' => 0,
            'published_at' => now(),
        ];
    }
}
