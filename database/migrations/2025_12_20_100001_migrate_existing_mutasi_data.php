<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Memindahkan data mutasi dari tabel siswa ke tabel mutasi
     */
    public function up(): void
    {
        // Pindahkan data mutasi yang sudah ada dari tabel siswa ke tabel mutasi
        $siswasMutasi = DB::table('siswa')
            ->whereIn('status', ['Mutasi Keluar', 'Mutasi Pindah'])
            ->whereNotNull('tanggal_mutasi')
            ->get();

        foreach ($siswasMutasi as $siswa) {
            DB::table('mutasi')->insert([
                'siswa_id' => $siswa->id,
                'jenis_mutasi' => $siswa->status,
                'tanggal_mutasi' => $siswa->tanggal_mutasi,
                'sekolah_tujuan' => $siswa->sekolah_tujuan ?? null,
                'alasan_pindah' => $siswa->alasan_pindah ?? null,
                'keterangan_mutasi' => $siswa->keterangan_mutasi ?? null,
                'kelas_terakhir_id' => $siswa->kelas_terakhir_id ?? null,
                'created_by' => null, // Data lama tidak ada created_by
                'created_at' => $siswa->updated_at ?? now(),
                'updated_at' => $siswa->updated_at ?? now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan data mutasi ke tabel siswa (opsional, biasanya tidak diperlukan)
        // Migration ini hanya untuk memindahkan data, tidak perlu rollback
    }
};

