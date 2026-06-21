<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('educations')) {
            Schema::create('educations', function (Blueprint $table): void {
                $table->id();
                $table->string('institution_name', 180);
                $table->string('degree', 150);
                $table->string('field_of_study', 150)->nullable();
                $table->string('location', 150)->nullable();
                $table->year('start_year');
                $table->year('end_year')->nullable();
                $table->boolean('is_current')->default(false);
                $table->text('description')->nullable();
                $table->string('institution_logo')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
                $table->index(['is_published', 'sort_order']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
