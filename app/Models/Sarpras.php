<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarpras extends Model
{
    protected $table = 'sarpras';

    protected $fillable = [
        'kode_inventaris',
        'nama_barang',
        'jumlah',
        'kondisi',
        'lokasi',
        'keterangan'
    ];
}
