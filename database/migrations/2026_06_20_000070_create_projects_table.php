<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('project_category_id')->nullable()->constrained()->nullOnDelete();
                $table->string('title', 180);
                $table->string('slug', 200)->unique();
                $table->text('short_description');
                $table->longText('full_description')->nullable();
                $table->json('technologies')->nullable();
                $table->year('project_year')->nullable();
                $table->enum('project_status', ['prototype', 'development', 'completed', 'maintenance'])->default('completed');
                $table->string('thumbnail')->nullable();
                $table->string('demo_url')->nullable();
                $table->string('repository_url')->nullable();
                $table->string('client_name', 150)->nullable();
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_published')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->string('meta_title', 160)->nullable();
                $table->string('meta_description', 255)->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
                $table->index(['is_published', 'is_featured']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
