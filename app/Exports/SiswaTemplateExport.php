<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class SiswaTemplateExport implements FromCollection, WithHeadings, WithColumnFormatting
{
    public function collection()
    {
        return new Collection([
            [
                'NISN' => '9988776654',
                'NISM' => 'SIR-2025-001',
                'NISPP' => '0001',
                'NIK' => '3374120912090003',
                'Nama' => 'Contoh: Siti Rahma',
                'Jenis Kelamin' => 'Perempuan',
                'Tempat Lahir' => 'Tegal',
                'Tanggal Lahir (YYYY-MM-DD)' => '2012-09-12',
                'Tanggal Diterima (YYYY-MM-DD)' => '2025-07-01',
                'Provinsi' => 'Jawa Tengah',
                'Kabupaten/Kota' => 'Kota Tegal',
                'Alamat' => 'Jl. Kenanga No. 5',
                'No. HP' => '08123456789',
                'Nama Ayah' => 'Budi Santoso',
                'Nama Ibu' => 'Rini Astuti',
                'Alergi' => 'Kacang',
                'Penyakit Bawaan' => 'Asma',
                'Kelas' => 'VII A',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'NISN',
            'NISM',
            'NISPP',
            'NIK',
            'Nama',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir (YYYY-MM-DD)',
            'Tanggal Diterima (YYYY-MM-DD)',
            'Provinsi',
            'Kabupaten/Kota',
            'Alamat',
            'No. HP',
            'Nama Ayah',
            'Nama Ibu',
            'Alergi',
            'Penyakit Bawaan',
            'Kelas'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_TEXT,
            'E' => NumberFormat::FORMAT_TEXT,
            'F' => NumberFormat::FORMAT_TEXT,
            'G' => NumberFormat::FORMAT_TEXT,
            'H' => NumberFormat::FORMAT_DATE_YYYYMMDD2,
            'I' => NumberFormat::FORMAT_DATE_YYYYMMDD2,
            'J' => NumberFormat::FORMAT_TEXT,
            'K' => NumberFormat::FORMAT_TEXT,
            'L' => NumberFormat::FORMAT_TEXT,
            'M' => NumberFormat::FORMAT_TEXT,
            'N' => NumberFormat::FORMAT_TEXT,
            'O' => NumberFormat::FORMAT_TEXT,
            'P' => NumberFormat::FORMAT_TEXT,
            'Q' => NumberFormat::FORMAT_TEXT,
            'R' => NumberFormat::FORMAT_TEXT,
        ];
    }
}

