<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom administrator ke tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)
                ->default('user')
                ->after('password')
                ->index();

            $table->boolean('is_active')
                ->default(true)
                ->after('role')
                ->index();

            $table->boolean('force_password_change')
                ->default(true)
                ->after('is_active');

            $table->timestamp('last_login_at')
                ->nullable()
                ->after('force_password_change');
        });
    }

    /**
     * Menghapus kembali kolom administrator.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_active']);

            $table->dropColumn([
                'role',
                'is_active',
                'force_password_change',
                'last_login_at',
            ]);
        });
    }
};