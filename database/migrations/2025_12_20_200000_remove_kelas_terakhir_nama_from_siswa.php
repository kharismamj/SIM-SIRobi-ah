<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menghapus redundansi kelas_terakhir_nama dari tabel siswa
     */
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Hanya hapus kolom jika benar-benar ada
            if (Schema::hasColumn('siswa', 'kelas_terakhir_nama')) {
                $table->dropColumn('kelas_terakhir_nama');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('kelas_terakhir_nama')->nullable()->after('alasan_pindah');
        });
    }
};

