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
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->decimal('biaya_pendaftaran', 12, 2)->nullable()->after('keterangan');
            $table->text('keterangan_biaya_bulanan')->nullable()->after('biaya_pendaftaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn(['biaya_pendaftaran', 'keterangan_biaya_bulanan']);
        });
    }
};
