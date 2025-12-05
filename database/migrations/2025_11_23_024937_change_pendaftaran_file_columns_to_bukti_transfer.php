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
            $table->dropColumn(['gambar_biaya', 'gambar_brosur']);
            $table->string('bukti_transfer_pendaftaran')->nullable()->after('keterangan');
            $table->enum('jenis_pendaftaran', ['MTS', 'Takhasus'])->default('MTS')->after('kelas_daftar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->string('gambar_biaya')->nullable();
            $table->string('gambar_brosur')->nullable();
            $table->dropColumn(['bukti_transfer_pendaftaran', 'jenis_pendaftaran']);
        });
    }
};
