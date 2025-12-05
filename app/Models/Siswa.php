<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nisn',
        'nism',
        'nispp',
        'nik',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'tanggal_diterima',
        'tempat_lahir',
        'prov',
        'kab_ko',
        'alamat',
        'no_hp',
        'nama_ayah',
        'nama_ibu',
        'alergi',
        'penyakit_bawaan',
        'foto',
        'kelas_id',
        'status',
        // Field mutasi sudah dipindahkan ke tabel mutasi
        // Field kelas_terakhir sudah dipindahkan ke tabel mutasi dan alumni
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function keuangan()
    {
        return $this->hasMany(Keuangan::class);
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }

    /**
     * Relasi ke Mutasi (history mutasi)
     */
    public function mutasi()
    {
        return $this->hasMany(Mutasi::class);
    }

    /**
     * Mutasi terakhir (yang aktif)
     */
    public function mutasiTerakhir()
    {
        return $this->hasOne(Mutasi::class)->latestOfMany('tanggal_mutasi');
    }

    /**
     * Accessor untuk kelas_terakhir_nama (mengambil dari mutasi atau alumni)
     */
    public function getKelasTerakhirNamaAttribute()
    {
        // Cek dari mutasi terakhir
        if ($this->mutasiTerakhir && $this->mutasiTerakhir->kelasTerakhir) {
            return $this->mutasiTerakhir->kelasTerakhir->nama_kelas;
        }
        
        // Cek dari alumni
        if ($this->alumni && $this->alumni->kelasTerakhir) {
            return $this->alumni->kelasTerakhir->nama_kelas;
        }
        
        return null;
    }

    /**
     * Relasi ke Alumni
     */
    public function alumni()
    {
        return $this->hasOne(Alumni::class);
    }
}
