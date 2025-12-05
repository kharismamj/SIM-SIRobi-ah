<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            if (Schema::hasColumn('guru', 'mapel')) {
                $table->dropColumn('mapel');
            }

            $table->string('tempat_lahir')->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->date('tmt')->nullable()->after('tanggal_lahir');
            $table->string('nik', 25)->nullable()->after('tmt')->unique();
        });

        // Allow NIPY to be nullable so it can be generated otomatis
        DB::statement('ALTER TABLE guru MODIFY nipy VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropUnique('guru_nik_unique');
            $table->dropColumn(['tempat_lahir', 'tanggal_lahir', 'tmt', 'nik']);
            $table->string('mapel')->nullable()->after('jenis_kelamin');
        });

        DB::statement('ALTER TABLE guru MODIFY nipy VARCHAR(255) NOT NULL');
    }
};
