<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('nispp')->nullable()->after('nism');
            $table->string('nik')->nullable()->after('nispp');
            $table->string('tempat_lahir')->nullable()->after('tanggal_lahir');
            $table->string('nama_ayah')->nullable()->after('no_hp');
            $table->string('nama_ibu')->nullable()->after('nama_ayah');
            $table->text('alergi')->nullable()->after('nama_ibu');
            $table->text('penyakit_bawaan')->nullable()->after('alergi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn(['nispp', 'nik', 'tempat_lahir', 'nama_ayah', 'nama_ibu', 'alergi', 'penyakit_bawaan']);
        });
    }
};
