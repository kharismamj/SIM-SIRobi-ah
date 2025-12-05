<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';

    protected $fillable = [
        'nama',
        'nisn',
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'alergi',
        'penyakit_bawaan',
        'tau_dari_mana',
        'ukuran_seragam',
        'nama_ayah',
        'pekerjaan_ayah',
        'no_hp_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'no_hp_ibu',
        'asal_sekolah',
        'kelas_daftar',
        'jenis_pendaftaran',
        'bukti_transfer_pendaftaran',
        'status',
        'catatan_admin',
    ];
}
