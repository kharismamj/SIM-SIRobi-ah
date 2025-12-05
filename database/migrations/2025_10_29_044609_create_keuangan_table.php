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
        Schema::create('keuangan', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['Syahriyyah', 'Daftar Ulang', 'Iuran', 'Uang Jajan', 'BOS']);
            $table->foreignId('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal');
            $table->string('keterangan')->nullable();
            $table->enum('status', ['Lunas', 'Belum Lunas', 'Cicilan'])->default('Belum Lunas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keuangan');
    }
};
