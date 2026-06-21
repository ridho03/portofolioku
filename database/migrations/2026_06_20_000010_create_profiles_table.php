<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('profiles')) {
            Schema::create('profiles', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('full_name', 150);
                $table->string('professional_title', 180);
                $table->text('short_description')->nullable();
                $table->longText('biography')->nullable();
                $table->string('profile_photo')->nullable();
                $table->string('cover_image')->nullable();
                $table->string('public_email', 150)->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('whatsapp_number', 30)->nullable();
                $table->string('location', 150)->nullable();
                $table->string('availability_status', 100)->nullable();
                $table->unsignedSmallInteger('years_experience')->default(0);
                $table->unsignedSmallInteger('completed_projects')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
