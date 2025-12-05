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
            $table->enum('status', ['Aktif', 'Mutasi Keluar', 'Mutasi Pindah', 'Lulus'])->default('Aktif')->after('kelas_id');
            $table->date('tanggal_mutasi')->nullable()->after('status');
            $table->text('keterangan_mutasi')->nullable()->after('tanggal_mutasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn(['status', 'tanggal_mutasi', 'keterangan_mutasi']);
        });
    }
};
