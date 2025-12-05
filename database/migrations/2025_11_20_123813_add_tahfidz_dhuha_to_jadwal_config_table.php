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
        Schema::table('jadwal_config', function (Blueprint $table) {
            $table->integer('durasi_tahfidz')->nullable()->after('durasi_istirahat'); // Durasi jam tahfidz dalam menit
            $table->time('waktu_tahfidz')->nullable()->after('durasi_tahfidz'); // Waktu mulai tahfidz
            $table->integer('durasi_dhuha_tadarus')->nullable()->after('waktu_tahfidz'); // Durasi Dhuha plus tadarus dalam menit
            $table->time('waktu_dhuha_tadarus')->nullable()->after('durasi_dhuha_tadarus'); // Waktu mulai Dhuha plus tadarus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_config', function (Blueprint $table) {
            $table->dropColumn(['durasi_tahfidz', 'waktu_tahfidz', 'durasi_dhuha_tadarus', 'waktu_dhuha_tadarus']);
        });
    }
};
