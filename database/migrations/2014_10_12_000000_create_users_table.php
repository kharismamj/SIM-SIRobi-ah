<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Data dasar akun
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password')->nullable(); // bisa null karena login Google

            // Google OAuth
            $table->string('google_id')->nullable();
            $table->string('avatar')->nullable();

            // Role/hak akses
            $table->enum('role', [
                'Administrator',
                'Kepala Madrasah',
                'Guru',
                'Wali Kelas',
                'Kesiswaan',
                'Kurikulum',
                'Sarpras'
            ])->default('Guru');

            // Relasi opsional ke tabel guru (karena hanya guru yg punya data guru)


            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
