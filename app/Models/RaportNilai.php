<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RaportNilai extends Model
{
    use HasFactory;

    protected $table = 'raport_nilai';

    protected $fillable = [
        'raport_id',
        'mapel_id',
        'nilai_tugas',
        'nilai_ulangan',
        'nilai_praktik',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'predikat',
        'deskripsi_nilai',
    ];

    protected $casts = [
        'nilai_tugas' => 'decimal:2',
        'nilai_ulangan' => 'decimal:2',
        'nilai_praktik' => 'decimal:2',
        'nilai_uts' => 'decimal:2',
        'nilai_uas' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
    ];

    public function raport()
    {
        return $this->belongsTo(Raport::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
}
