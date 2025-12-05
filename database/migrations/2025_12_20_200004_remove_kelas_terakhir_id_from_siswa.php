<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menghapus kelas_terakhir_id dari siswa setelah semua data dipindahkan
     */
    public function up(): void
    {
        // Hapus kelas_terakhir_id karena sekarang ada di tabel mutasi dan alumni
        // Hanya hapus jika kolom benar-benar ada
        if (Schema::hasColumn('siswa', 'kelas_terakhir_id')) {
            // Cari nama foreign key dari informasi schema
            try {
                $foreignKeyName = DB::selectOne("
                    SELECT CONSTRAINT_NAME 
                    FROM information_schema.KEY_COLUMN_USAGE 
                    WHERE TABLE_SCHEMA = DATABASE() 
                    AND TABLE_NAME = 'siswa' 
                    AND COLUMN_NAME = 'kelas_terakhir_id' 
                    AND REFERENCED_TABLE_NAME IS NOT NULL
                    LIMIT 1
                ");
                
                if ($foreignKeyName && isset($foreignKeyName->CONSTRAINT_NAME)) {
                    DB::statement("ALTER TABLE siswa DROP FOREIGN KEY `{$foreignKeyName->CONSTRAINT_NAME}`");
                }
            } catch (\Exception $e) {
                // Skip jika foreign key tidak ada atau sudah dihapus
            }
            
            // Hapus kolom
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropColumn('kelas_terakhir_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->unsignedBigInteger('kelas_terakhir_id')->nullable()->after('alasan_pindah');
            $table->foreign('kelas_terakhir_id')->references('id')->on('kelas')->nullOnDelete();
        });
    }
};

