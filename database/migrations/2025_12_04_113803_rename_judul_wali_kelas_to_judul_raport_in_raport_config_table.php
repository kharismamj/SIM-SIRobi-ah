<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if column exists before renaming
        if (Schema::hasColumn('raport_config', 'judul_wali_kelas')) {
            // For MySQL, use ALTER TABLE to rename column
            DB::statement("ALTER TABLE raport_config CHANGE COLUMN judul_wali_kelas judul_raport VARCHAR(255) DEFAULT 'SISTEM INFORMASI SIROBI\\'AH\\nRAPORT SISWA'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Check if column exists before renaming back
        if (Schema::hasColumn('raport_config', 'judul_raport')) {
            // For MySQL, use ALTER TABLE to rename column back
            DB::statement("ALTER TABLE raport_config CHANGE COLUMN judul_raport judul_wali_kelas VARCHAR(255) DEFAULT 'Wali Kelas'");
        }
    }
};
