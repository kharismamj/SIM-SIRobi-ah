<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';

    protected $fillable = [
        'siswa_id',
        'kelas_terakhir_id',
        'tahun_lulus',
        'keterangan',
    ];

    protected $casts = [
        'tahun_lulus' => 'integer',
    ];

    /**
     * Relasi ke Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Relasi ke Kelas Terakhir
     */
    public function kelasTerakhir()
    {
        return $this->belongsTo(Kelas::class, 'kelas_terakhir_id');
    }
    
    /**
     * Helper method untuk mendapatkan nama kelas terakhir dengan aman
     */
    public function getNamaKelasTerakhirAttribute()
    {
        if ($this->relationLoaded('kelasTerakhir') && $this->kelasTerakhir) {
            return $this->kelasTerakhir->nama_kelas;
        }
        
        if ($this->kelas_terakhir_id) {
            $kelas = Kelas::find($this->kelas_terakhir_id);
            return $kelas ? $kelas->nama_kelas : null;
        }
        
        return null;
    }

    /**
     * Accessor untuk mendapatkan data siswa (backward compatibility)
     * Untuk memudahkan migrasi dari struktur lama
     */
    public function getNisnAttribute()
    {
        return $this->siswa ? $this->siswa->nisn : null;
    }

    public function getNamaAttribute()
    {
        return $this->siswa ? $this->siswa->nama : null;
    }

    public function getNismAttribute()
    {
        return $this->siswa ? $this->siswa->nism : null;
    }

    public function getNisppAttribute()
    {
        return $this->siswa ? $this->siswa->nispp : null;
    }

    public function getNikAttribute()
    {
        return $this->siswa ? $this->siswa->nik : null;
    }

    public function getJenisKelaminAttribute()
    {
        return $this->siswa ? $this->siswa->jenis_kelamin : null;
    }

    public function getTanggalLahirAttribute()
    {
        return $this->siswa ? $this->siswa->tanggal_lahir : null;
    }

    public function getTanggalDiterimaAttribute()
    {
        return $this->siswa ? $this->siswa->tanggal_diterima : null;
    }

    public function getTempatLahirAttribute()
    {
        return $this->siswa ? $this->siswa->tempat_lahir : null;
    }

    public function getAlamatAttribute()
    {
        return $this->siswa ? $this->siswa->alamat : null;
    }

    public function getNoHpAttribute()
    {
        return $this->siswa ? $this->siswa->no_hp : null;
    }

    public function getNamaAyahAttribute()
    {
        return $this->siswa ? $this->siswa->nama_ayah : null;
    }

    public function getNamaIbuAttribute()
    {
        return $this->siswa ? $this->siswa->nama_ibu : null;
    }
}
