<?php

namespace App\Imports;

use App\Models\Mapel;
use App\Models\Guru;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class MapelImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Cari guru berdasarkan nama (opsional)
        $guru = null;
        $guruNama = $row['guru_pengampu'] ?? $row['Guru Pengampu'] ?? null;
        if (!empty($guruNama)) {
            $guru = Guru::where('nama', $guruNama)->first();
        }
        
        return new Mapel([
            'kode_mapel' => $row['kode_mapel'] ?? $row['Kode Mapel'] ?? null,
            'nama_mapel' => $row['nama_mapel'] ?? $row['Nama Mapel'] ?? null,
            'tingkat' => $row['tingkat'] ?? $row['Tingkat'] ?? null,
            'keterangan' => $row['keterangan'] ?? $row['Keterangan'] ?? null,
            'guru_id' => $guru ? $guru->id : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_mapel' => 'required|unique:mapel,kode_mapel',
            'nama_mapel' => 'required',
        ];
    }
}

