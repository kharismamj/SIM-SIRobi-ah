<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class GuruTemplateExport implements FromCollection, WithHeadings, WithColumnFormatting
{
    public function collection()
    {
        return new Collection([
            [
                'NIPY' => 'Biarkan kosong (otomatis)',
                'Nama' => 'Contoh: Ahmad Robi',
                'Jenis Kelamin' => 'Laki-laki',
                'Tempat Lahir' => 'Tegal',
                'Tanggal Lahir (YYYY-MM-DD)' => '1985-05-20',
                'TMT (YYYY-MM-DD)' => '2020-07-01',
                'NIK' => '3374122005850001',
                'Alamat' => 'Jl. Merpati No. 10',
                'No. HP' => '081234567890',
                'Status' => 'Aktif',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'NIPY',
            'Nama',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir (YYYY-MM-DD)',
            'TMT (YYYY-MM-DD)',
            'NIK',
            'Alamat',
            'No. HP',
            'Status'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_TEXT,
            'E' => NumberFormat::FORMAT_DATE_YYYYMMDD2,
            'F' => NumberFormat::FORMAT_DATE_YYYYMMDD2,
            'G' => NumberFormat::FORMAT_TEXT,
            'H' => NumberFormat::FORMAT_TEXT,
            'I' => NumberFormat::FORMAT_TEXT,
            'J' => NumberFormat::FORMAT_TEXT,
        ];
    }
}

