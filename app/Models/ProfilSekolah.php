<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    use HasFactory;

    protected $fillable = [
        'sejarah',
        'visi',
        'misi',
        'struktur_organisasi',
        'gambar_biaya',
        'gambar_biaya_daftar_ulang',
    ];
}
