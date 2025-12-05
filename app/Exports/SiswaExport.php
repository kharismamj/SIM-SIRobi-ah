<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting, WithStyles
{
    protected $kelasId;

    public function __construct($kelasId = null)
    {
        $this->kelasId = $kelasId;
    }

    public function collection()
    {
        $query = Siswa::with('kelas');
        
        if ($this->kelasId) {
            $query->where('kelas_id', $this->kelasId);
        }
        
        return $query->get();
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
            'Tanggal Lahir',
            'Tanggal Diterima',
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

    public function map($siswa): array
    {
        return [
            (string)($siswa->nisn ?? ''),
            (string)($siswa->nism ?? ''),
            (string)($siswa->nispp ?? ''),
            (string)($siswa->nik ?? ''),
            $siswa->nama,
            $siswa->jenis_kelamin,
            $siswa->tempat_lahir ?? '',
            $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('Y-m-d') : '',
            $siswa->tanggal_diterima ? \Carbon\Carbon::parse($siswa->tanggal_diterima)->format('Y-m-d') : '',
            $siswa->prov ?? '',
            $siswa->kab_ko ?? '',
            $siswa->alamat ?? '',
            (string)($siswa->no_hp ?? ''),
            $siswa->nama_ayah ?? '',
            $siswa->nama_ibu ?? '',
            $siswa->alergi ?? '',
            $siswa->penyakit_bawaan ?? '',
            $siswa->kelas->nama_kelas ?? '',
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

    public function styles(Worksheet $sheet)
    {
        // Memaksa format text pada kolom angka (NISN, NISM, NISPP, NIK, No. HP)
        $highestRow = $sheet->getHighestRow();
        
        // Format kolom A (NISN), B (NISM), C (NISPP), D (NIK), M (No. HP) sebagai text
        $textColumns = ['A', 'B', 'C', 'D', 'M'];
        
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


