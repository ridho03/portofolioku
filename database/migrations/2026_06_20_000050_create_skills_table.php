<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('skills')) {
            Schema::create('skills', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('skill_category_id')->constrained()->cascadeOnDelete();
                $table->string('name', 100);
                $table->string('slug', 120)->unique();
                $table->string('icon')->nullable();
                $table->enum('proficiency_level', ['beginner', 'intermediate', 'advanced', 'expert'])->default('intermediate');
                $table->unsignedTinyInteger('proficiency_percentage')->default(0);
                $table->text('short_description')->nullable();
                $table->decimal('years_experience', 4, 1)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
                $table->index(['is_published', 'is_featured']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
