<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('experiences')) {
            Schema::create('experiences', function (Blueprint $table): void {
                $table->id();
                $table->string('company_name', 150);
                $table->string('position', 150);
                $table->string('employment_type', 50)->nullable();
                $table->string('location', 150)->nullable();
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->boolean('is_current')->default(false);
                $table->text('description')->nullable();
                $table->string('company_logo')->nullable();
                $table->string('company_url')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
                $table->index(['is_published', 'sort_order']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
