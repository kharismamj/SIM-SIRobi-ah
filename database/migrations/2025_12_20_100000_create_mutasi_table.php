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
        Schema::create('mutasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->enum('jenis_mutasi', ['Mutasi Keluar', 'Mutasi Pindah'])->default('Mutasi Keluar');
            $table->date('tanggal_mutasi');
            $table->string('sekolah_tujuan')->nullable();
            $table->text('alasan_pindah')->nullable();
            $table->text('keterangan_mutasi')->nullable();
            $table->foreignId('kelas_terakhir_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            // Index untuk performa query
            $table->index('siswa_id');
            $table->index('tanggal_mutasi');
            $table->index('jenis_mutasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi');
    }
};

