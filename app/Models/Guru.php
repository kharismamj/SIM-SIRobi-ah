<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $fillable = [
        'nipy',
        'nama',
        'kode_guru',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'tmt',
        'nik',
        'alamat',
        'no_hp',
        'status',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tmt' => 'date',
    ];

    protected $appends = [
        'umur',
    ];

    protected static function booted(): void
    {
        static::saving(function (Guru $guru) {
            if (!$guru->nipy && $guru->tmt && $guru->tanggal_lahir) {
                if (Carbon::parse($guru->tmt)->addYear()->lte(now())) {
                    $guru->nipy = self::generateNipy($guru);
                }
            }
        });
    }

    public function getUmurAttribute(): ?int
    {
        if (!$this->tanggal_lahir) {
            return null;
        }

        return Carbon::parse($this->tanggal_lahir)->age;
    }

    public static function generateNipy(Guru $guru): string
    {
        $sequence = self::nextSequenceNumber();
        $tmt = Carbon::parse($guru->tmt);
        $lahir = Carbon::parse($guru->tanggal_lahir);

        return sprintf(
            '%02d%02d%04d%02d%02d%04d',
            $sequence,
            $tmt->month,
            $tmt->year,
            $lahir->day,
            $lahir->month,
            $lahir->year
        );
    }

    protected static function nextSequenceNumber(): int
    {
        $latestNipy = self::whereNotNull('nipy')
            ->orderByDesc('nipy')
            ->value('nipy');

        $current = $latestNipy ? (int)substr($latestNipy, 0, 2) : 0;
        $next = $current + 1;

        if ($next > 99) {
            $next = $next % 100;
            if ($next === 0) {
                $next = 1;
            }
        }

        return $next;
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function perangkatPembelajaran()
    {
        return $this->hasMany(PerangkatPembelajaran::class);
    }

    public function jurnalGuru()
    {
        return $this->hasMany(JurnalGuru::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function mapel()
    {
        return $this->hasMany(Mapel::class);
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }
}
