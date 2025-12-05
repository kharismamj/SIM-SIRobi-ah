<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting, WithStyles
{
    public function collection()
    {
        return Guru::all();
    }

    public function headings(): array
    {
        return [
            'NIPY',
            'Nama',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Umur',
            'TMT',
            'NIK',
            'Alamat',
            'No. HP',
            'Status'
        ];
    }

    public function map($guru): array
    {
        return [
            (string)($guru->nipy ?? ''),
            $guru->nama,
            $guru->jenis_kelamin,
            $guru->tempat_lahir ?? '',
            optional($guru->tanggal_lahir)->format('d-m-Y') ?? '',
            $guru->umur ?? '',
            optional($guru->tmt)->format('d-m-Y') ?? '',
            (string)($guru->nik ?? ''),
            $guru->alamat ?? '',
            (string)($guru->no_hp ?? ''),
            $guru->status ?? '',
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
            'F' => NumberFormat::FORMAT_TEXT,
            'G' => NumberFormat::FORMAT_DATE_YYYYMMDD2,
            'H' => NumberFormat::FORMAT_TEXT,
            'I' => NumberFormat::FORMAT_TEXT,
            'J' => NumberFormat::FORMAT_TEXT,
            'K' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Memaksa format text pada kolom angka (NIPY, NIK, No. HP)
        $highestRow = $sheet->getHighestRow();
        
        // Format kolom A (NIPY), H (NIK), J (No. HP) sebagai text
        $textColumns = ['A', 'H', 'J'];
        
        foreach ($textColumns as $column) {
            for ($row = 2; $row <= $highestRow; $row++) {
                $cell = $sheet->getCell($column . $row);
                $value = $cell->getValue();
                if ($value !== null && $value !== '') {
                    // Set sebagai text type untuk memaksa format text
                    $cell->setValueExplicit((string)$value, DataType::TYPE_STRING);
                }
            }
        }
        
        return [];
    }
}


