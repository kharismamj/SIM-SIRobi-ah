<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RaportConfig extends Model
{
    use HasFactory;

    protected $table = 'raport_config';

    protected $fillable = [
        'judul_raport',
        'bobot_tugas',
        'bobot_ulangan',
        'bobot_praktik',
        'bobot_uts',
        'bobot_uas',
        'deskripsi_sangat_baik',
        'deskripsi_baik',
        'deskripsi_cukup',
        'deskripsi_kurang',
    ];

    protected $casts = [
        'bobot_tugas' => 'decimal:2',
        'bobot_ulangan' => 'decimal:2',
        'bobot_praktik' => 'decimal:2',
        'bobot_uts' => 'decimal:2',
        'bobot_uas' => 'decimal:2',
    ];

    public static function getConfig()
    {
        return self::first() ?? self::create([
            'judul_raport' => 'SISTEM INFORMASI SIROBI\'AH\nRAPORT SISWA',
            'bobot_tugas' => 30.00,
            'bobot_ulangan' => 30.00,
            'bobot_praktik' => 20.00,
            'bobot_uts' => 10.00,
            'bobot_uas' => 10.00,
        ]);
    }
}
