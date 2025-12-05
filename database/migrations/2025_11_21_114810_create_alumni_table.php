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
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique();
            $table->string('nism')->unique();
            $table->string('nispp')->nullable();
            $table->string('nik')->nullable();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['Perempuan', 'Laki-laki']);
            $table->date('tanggal_lahir');
            $table->date('tanggal_diterima')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->string('prov')->nullable();
            $table->string('kab_ko')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->text('alergi')->nullable();
            $table->text('penyakit_bawaan')->nullable();
            $table->string('foto')->nullable();
            $table->string('kelas_terakhir')->nullable();
            $table->year('tahun_lulus');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
