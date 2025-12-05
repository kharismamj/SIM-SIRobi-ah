<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Normalisasi tabel alumni dengan membuat relasi ke siswa
     */
    public function up(): void
    {
        // Simpan data alumni yang sudah ada (untuk migrasi)
        $existingAlumni = DB::table('alumni')->get();
        
        // Hapus tabel alumni lama
        Schema::dropIfExists('alumni');
        
        // Buat tabel alumni baru dengan struktur normalisasi
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->nullable()->constrained('siswa')->nullOnDelete();
            $table->foreignId('kelas_terakhir_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->year('tahun_lulus');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Index untuk performa
            $table->index('siswa_id');
            $table->index('tahun_lulus');
        });
        
        // Migrasi data alumni lama ke struktur baru
        // Mencari siswa berdasarkan NISN untuk mendapatkan siswa_id
        foreach ($existingAlumni as $alumni) {
            // Cari siswa berdasarkan NISN
            $siswa = DB::table('siswa')->where('nisn', $alumni->nisn)->first();
            
            if ($siswa) {
                // Cari kelas berdasarkan nama kelas terakhir
                $kelasTerakhirId = null;
                if ($alumni->kelas_terakhir) {
                    $kelas = DB::table('kelas')->where('nama_kelas', $alumni->kelas_terakhir)->first();
                    if ($kelas) {
                        $kelasTerakhirId = $kelas->id;
                    }
                }
                
                // Insert ke tabel alumni baru
                DB::table('alumni')->insert([
                    'siswa_id' => $siswa->id,
                    'kelas_terakhir_id' => $kelasTerakhirId,
                    'tahun_lulus' => $alumni->tahun_lulus,
                    'keterangan' => $alumni->keterangan,
                    'created_at' => $alumni->created_at ?? now(),
                    'updated_at' => $alumni->updated_at ?? now(),
                ]);
            }
            // Jika siswa tidak ditemukan, data alumni tidak bisa di-migrate
            // Data tersebut akan hilang (karena tidak ada referensi siswa)
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni');
        
        // Kembalikan struktur lama (jika diperlukan)
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique();
            $table->string('nism')->unique();
            $table->string('nispp')->nullable();
            $table->string('nik')->nullable();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['Perempuan', 'Laki-laki']);
            $table->date('tanggal_lahir');
            $table->date('tanggal_diterima')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->string('prov')->nullable();
            $table->string('kab_ko')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->text('alergi')->nullable();
            $table->text('penyakit_bawaan')->nullable();
            $table->string('foto')->nullable();
            $table->string('kelas_terakhir')->nullable();
            $table->year('tahun_lulus');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }
};

