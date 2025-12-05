<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalConfig extends Model
{
    use HasFactory;

    protected $table = 'jadwal_config';

    protected $fillable = [
        'hari',
        'jam_mulai',
        'durasi_jam_pelajaran',
        'durasi_istirahat',
        'jumlah_jam_perhari',
        'waktu_istirahat',
        'durasi_tahfidz',
        'waktu_tahfidz',
        'durasi_dhuha_tadarus',
        'waktu_dhuha_tadarus',
        'aktif'
    ];

    protected $casts = [
        'aktif' => 'boolean'
    ];
}
