<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kesiswaan', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', [
                'kegiatan',
                'prestasi_siswa',
                'prestasi_guru',
                'prestasi_sekolah'
            ]);
            $table->string('judul');
            $table->text('deskripsi');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kesiswaan');
    }
};
