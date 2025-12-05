<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    use HasFactory;

    protected $table = 'mutasi';

    protected $fillable = [
        'siswa_id',
        'jenis_mutasi',
        'tanggal_mutasi',
        'sekolah_tujuan',
        'alasan_pindah',
        'keterangan_mutasi',
        'kelas_terakhir_id',
        'created_by',
    ];

    protected $casts = [
        'tanggal_mutasi' => 'date',
    ];

    /**
     * Relasi ke Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi ke Kelas (kelas terakhir)
     */
    public function kelasTerakhir()
    {
        return $this->belongsTo(Kelas::class, 'kelas_terakhir_id');
    }

    /**
     * Relasi ke User (yang membuat mutasi)
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
