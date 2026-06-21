<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_category_id')->nullable()->constrained()->nullOnDelete();
                $table->string('title', 200);
                $table->string('slug', 220)->unique();
                $table->text('excerpt')->nullable();
                $table->longText('content');
                $table->string('thumbnail')->nullable();
                $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
                $table->boolean('is_featured')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->unsignedBigInteger('view_count')->default(0);
                $table->string('meta_title', 160)->nullable();
                $table->string('meta_description', 255)->nullable();
                $table->string('meta_keywords')->nullable();
                $table->timestamps();
                $table->index(['status', 'published_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
