<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapel';

    protected $fillable = ['nama_mapel', 'kode_mapel', 'tingkat', 'keterangan', 'guru_id'];

    public function perangkatPembelajaran()
    {
        return $this->hasMany(PerangkatPembelajaran::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function jurnalGuru()
    {
        return $this->hasMany(JurnalGuru::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
