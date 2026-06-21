<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('visitor_logs')) {
            Schema::create('visitor_logs', function (Blueprint $table): void {
                $table->id();
                $table->string('visitor_hash', 64);
                $table->string('path', 500);
                $table->string('page_type', 100)->nullable();
                $table->unsignedBigInteger('reference_id')->nullable();
                $table->string('referrer', 500)->nullable();
                $table->string('device_type', 30)->nullable();
                $table->string('browser', 80)->nullable();
                $table->string('operating_system', 80)->nullable();
                $table->timestamp('visited_at');
                $table->index('visited_at');
                $table->index(['visitor_hash', 'visited_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
    }
};
