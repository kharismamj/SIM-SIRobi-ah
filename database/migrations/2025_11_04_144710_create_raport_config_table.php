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
        Schema::create('raport_config', function (Blueprint $table) {
            $table->id();
            $table->string('judul_wali_kelas')->default('Wali Kelas');
            $table->decimal('bobot_tugas', 5, 2)->default(30.00);
            $table->decimal('bobot_ulangan', 5, 2)->default(30.00);
            $table->decimal('bobot_praktik', 5, 2)->default(20.00);
            $table->decimal('bobot_uts', 5, 2)->default(10.00);
            $table->decimal('bobot_uas', 5, 2)->default(10.00);
            $table->text('deskripsi_sangat_baik')->nullable();
            $table->text('deskripsi_baik')->nullable();
            $table->text('deskripsi_cukup')->nullable();
            $table->text('deskripsi_kurang')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raport_config');
    }
};
