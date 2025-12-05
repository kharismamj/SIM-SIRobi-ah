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
        // Menambahkan 'Bendahara' ke enum role
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Administrator', 'Kepala Madrasah', 'Guru', 'Wali Kelas', 'Kesiswaan', 'Kurikulum', 'Sarpras', 'Bendahara') DEFAULT 'Guru'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Mengembalikan ke enum tanpa 'Bendahara'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Administrator', 'Kepala Madrasah', 'Guru', 'Wali Kelas', 'Kesiswaan', 'Kurikulum', 'Sarpras') DEFAULT 'Guru'");
    }
};
