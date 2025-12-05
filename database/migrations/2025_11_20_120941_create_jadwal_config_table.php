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
        Schema::create('jadwal_config', function (Blueprint $table) {
            $table->id();
            $table->string('hari'); // Senin, Selasa, Rabu, Kamis, Jumat, Sabtu
            $table->time('jam_mulai'); // Waktu mulai pelajaran pertama
            $table->integer('durasi_jam_pelajaran'); // Durasi setiap jam pelajaran dalam menit
            $table->integer('durasi_istirahat'); // Durasi istirahat dalam menit
            $table->integer('jumlah_jam_perhari'); // Jumlah jam pelajaran per hari
            $table->time('waktu_istirahat')->nullable(); // Waktu istirahat (opsional)
            $table->boolean('aktif')->default(true); // Apakah hari ini aktif
            $table->timestamps();
            
            $table->unique('hari'); // Setiap hari hanya punya satu konfigurasi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_config');
    }
};
