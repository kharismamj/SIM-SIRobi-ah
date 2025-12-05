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
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nisn')->nullable();
            $table->enum('jenis_kelamin', ['Perempuan', 'Laki-laki']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('alamat');
            $table->string('no_hp');
            $table->string('email')->nullable();
            
            // Data Orang Tua
            $table->string('nama_ayah');
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('no_hp_ayah')->nullable();
            $table->string('nama_ibu');
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('no_hp_ibu')->nullable();
            
            // Data Pendaftaran
            $table->string('asal_sekolah')->nullable();
            $table->enum('kelas_daftar', ['7', '8', '9'])->default('7');
            $table->text('keterangan')->nullable();
            
            // File Upload
            $table->string('gambar_biaya')->nullable();
            $table->string('gambar_brosur')->nullable();
            
            // Status
            $table->enum('status', ['Baru', 'Diverifikasi', 'Diterima', 'Ditolak'])->default('Baru');
            $table->text('catatan_admin')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
