<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KonfigurasiPembayaran extends Model
{
    use HasFactory;

    protected $table = 'konfigurasi_pembayaran';

    protected $fillable = [
        'kelas_id',
        'jenis_pembayaran',
        'nominal',
        'tahun',
        'keterangan'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
