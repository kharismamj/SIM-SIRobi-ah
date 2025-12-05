<?php

namespace App\Exports;

use App\Models\Mapel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MapelExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Mapel::with('guru')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Mapel',
            'Nama Mapel',
            'Tingkat',
            'Keterangan',
            'Guru Pengampu'
        ];
    }

    public function map($mapel): array
    {
        return [
            $mapel->kode_mapel,
            $mapel->nama_mapel,
            $mapel->tingkat ?? '',
            $mapel->keterangan ?? '',
            $mapel->guru->nama ?? '',
        ];
    }
}


