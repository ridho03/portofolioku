<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('social_links')) {
            Schema::create('social_links', function (Blueprint $table): void {
                $table->id();
                $table->string('platform', 50);
                $table->string('label', 100)->nullable();
                $table->string('url');
                $table->string('icon', 100)->nullable();
                $table->string('username', 100)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
