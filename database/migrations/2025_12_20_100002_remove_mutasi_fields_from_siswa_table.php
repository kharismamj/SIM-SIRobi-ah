<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menghapus field mutasi dari tabel siswa setelah data dipindahkan
     */
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Hapus field mutasi yang sudah dipindahkan ke tabel mutasi
            // Hanya hapus kolom yang benar-benar ada
            $columnsToDrop = [];
            
            if (Schema::hasColumn('siswa', 'tanggal_mutasi')) {
                $columnsToDrop[] = 'tanggal_mutasi';
            }
            if (Schema::hasColumn('siswa', 'keterangan_mutasi')) {
                $columnsToDrop[] = 'keterangan_mutasi';
            }
            if (Schema::hasColumn('siswa', 'sekolah_tujuan')) {
                $columnsToDrop[] = 'sekolah_tujuan';
            }
            if (Schema::hasColumn('siswa', 'alasan_pindah')) {
                $columnsToDrop[] = 'alasan_pindah';
            }
            if (Schema::hasColumn('siswa', 'kelas_terakhir_nama')) {
                $columnsToDrop[] = 'kelas_terakhir_nama';
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
            
            // kelas_terakhir_id tetap ada untuk siswa yang lulus (jika belum ada di alumni)
            // Akan dihapus setelah semua data lulus dipindahkan ke alumni
        });
        
        // Update status enum untuk hanya Aktif dan Lulus
        // Cek dulu apakah kolom status ada dan masih memiliki nilai Mutasi
        if (Schema::hasColumn('siswa', 'status')) {
            // Update siswa yang statusnya Mutasi menjadi Aktif (karena mutasi sekarang di tabel mutasi)
            DB::table('siswa')
                ->whereIn('status', ['Mutasi Keluar', 'Mutasi Pindah'])
                ->update(['status' => 'Aktif']);
            
            // Update status enum untuk hanya Aktif dan Lulus
            // Note: MySQL tidak support drop enum value langsung, jadi kita perlu alter column
            try {
                DB::statement("ALTER TABLE siswa MODIFY COLUMN status ENUM('Aktif', 'Lulus') DEFAULT 'Aktif'");
            } catch (\Exception $e) {
                // Jika sudah dalam format yang benar, skip
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Kembalikan field mutasi
            $table->enum('status', ['Aktif', 'Mutasi Keluar', 'Mutasi Pindah', 'Lulus'])->default('Aktif')->after('kelas_id');
            $table->date('tanggal_mutasi')->nullable()->after('status');
            $table->text('keterangan_mutasi')->nullable()->after('tanggal_mutasi');
            $table->string('sekolah_tujuan')->nullable()->after('keterangan_mutasi');
            $table->string('alasan_pindah')->nullable()->after('sekolah_tujuan');
            $table->string('kelas_terakhir_nama')->nullable()->after('alasan_pindah');
            $table->unsignedBigInteger('kelas_terakhir_id')->nullable()->after('kelas_terakhir_nama');
            $table->foreign('kelas_terakhir_id')->references('id')->on('kelas')->nullOnDelete();
        });
    }
};

