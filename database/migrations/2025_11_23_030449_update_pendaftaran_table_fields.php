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
            // Hapus kolom no_hp dan email dari data calon santri
            $table->dropColumn(['no_hp', 'email']);
            
            // Tambahkan kolom baru
            $table->string('nik')->nullable()->after('nisn');
            $table->text('alergi')->nullable()->after('alamat');
            $table->text('penyakit_bawaan')->nullable()->after('alergi');
            $table->string('tau_dari_mana')->nullable()->after('penyakit_bawaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            // Kembalikan kolom yang dihapus
            $table->string('no_hp')->after('alamat');
            $table->string('email')->nullable()->after('no_hp');
            
            // Hapus kolom yang ditambahkan
            $table->dropColumn(['nik', 'alergi', 'penyakit_bawaan', 'tau_dari_mana']);
        });
    }
};
