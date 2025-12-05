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
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->string('jenis_prestasi'); // Akademik, Non-Akademik, Olahraga, Seni, dll
            $table->string('nama_prestasi');
            $table->text('deskripsi')->nullable();
            $table->string('tingkat'); // Sekolah, Kecamatan, Kabupaten, Provinsi, Nasional, Internasional
            $table->string('juara')->nullable(); // Juara 1, 2, 3, Harapan, dll
            $table->date('tanggal');
            $table->integer('tahun');
            $table->string('penyelenggara')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
