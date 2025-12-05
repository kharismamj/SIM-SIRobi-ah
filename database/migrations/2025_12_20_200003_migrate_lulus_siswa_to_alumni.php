<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Memindahkan siswa yang statusnya Lulus ke tabel alumni jika belum ada
     */
    public function up(): void
    {
        // Pastikan tabel alumni sudah ada (dari migration 200001)
        if (!Schema::hasTable('alumni')) {
            return; // Skip jika tabel alumni belum ada
        }

        // Ambil siswa yang statusnya Lulus tapi belum ada di alumni
        $siswasLulus = DB::table('siswa')
            ->where('status', 'Lulus')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('alumni')
                    ->whereColumn('alumni.siswa_id', 'siswa.id');
            })
            ->get();

        foreach ($siswasLulus as $siswa) {
            // Gunakan tahun saat ini atau tahun dari updated_at
            $tahunLulus = date('Y');
            if ($siswa->updated_at) {
                $tahunLulus = date('Y', strtotime($siswa->updated_at));
            }

            // Ambil kelas_terakhir_id jika masih ada (akan dihapus di migration 200004)
            $kelasTerakhirId = null;
            if (Schema::hasColumn('siswa', 'kelas_terakhir_id')) {
                $kelasTerakhirId = $siswa->kelas_terakhir_id ?? null;
            } else {
                // Jika kelas_terakhir_id sudah dihapus, ambil dari kelas_id
                $kelasTerakhirId = $siswa->kelas_id ?? null;
            }

            // Buat data alumni
            DB::table('alumni')->insert([
                'siswa_id' => $siswa->id,
                'kelas_terakhir_id' => $kelasTerakhirId,
                'tahun_lulus' => $tahunLulus,
                'keterangan' => 'Lulus dari sekolah',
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
        // Tidak perlu rollback, data tetap ada di alumni
    }
};

