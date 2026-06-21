<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('resumes')) {
            Schema::create('resumes', function (Blueprint $table): void {
                $table->id();
                $table->string('title', 150);
                $table->string('file_path');
                $table->string('original_filename');
                $table->unsignedBigInteger('file_size');
                $table->string('version', 30)->nullable();
                $table->boolean('is_active')->default(true);
                $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
                $table->unsignedBigInteger('download_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
