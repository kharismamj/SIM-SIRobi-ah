<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Update kolom yang wajib (kecuali alergi dan penyakit_bawaan)
            $table->string('nispp')->nullable(false)->change();
            $table->string('nik')->nullable(false)->change();
            $table->string('tempat_lahir')->nullable(false)->change();
            $table->string('nama_ayah')->nullable(false)->change();
            $table->string('nama_ibu')->nullable(false)->change();
            // alergi dan penyakit_bawaan tetap nullable
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Kembalikan ke nullable
            $table->string('nispp')->nullable()->change();
            $table->string('nik')->nullable()->change();
            $table->string('tempat_lahir')->nullable()->change();
            $table->string('nama_ayah')->nullable()->change();
            $table->string('nama_ibu')->nullable()->change();
        });
    }
};
