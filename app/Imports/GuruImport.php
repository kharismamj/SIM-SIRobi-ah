<?php

namespace App\Imports;

use App\Models\Guru;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class GuruImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    public function model(array $row)
    {
        // Parse tanggal lahir dengan berbagai variasi header
        $tanggalLahirRaw = null;
        foreach ($row as $key => $value) {
            $keyLower = strtolower(trim($key));
            if (in_array($keyLower, [
                'tanggal_lahir',
                'tanggal lahir',
                'tanggal lahir (yyyy-mm-dd)',
                'tanggal_lahir_',
                'tanggal_lahir__',
            ]) || preg_match('/tanggal.*lahir/i', $keyLower)) {
                $tanggalLahirRaw = $value;
                break;
            }
        }
        
        // Fallback ke pencarian langsung jika tidak ditemukan
        if ($tanggalLahirRaw === null) {
            $tanggalLahirRaw = $row['tanggal_lahir']
                ?? $row['Tanggal Lahir']
                ?? $row['Tanggal Lahir (YYYY-MM-DD)']
                ?? $row['tanggal lahir']
                ?? $row['TANGGAL LAHIR']
                ?? null;
        }
        
        $tanggalLahir = $this->parseDate($tanggalLahirRaw);
        
        // Validasi manual jika tanggal lahir kosong atau tidak valid
        if (empty($tanggalLahir)) {
            $errorMsg = "Tanggal lahir harus diisi";
            if ($tanggalLahirRaw !== null && $tanggalLahirRaw !== '') {
                $rawType = gettype($tanggalLahirRaw);
                $rawValue = is_object($tanggalLahirRaw) 
                    ? (method_exists($tanggalLahirRaw, '__toString') ? $tanggalLahirRaw->__toString() : 'Object') 
                    : (string) $tanggalLahirRaw;
                $errorMsg = "Tanggal lahir tidak valid: '{$rawValue}' (tipe: {$rawType}). Format yang didukung: YYYY-MM-DD (contoh: 1985-05-20), DD/MM/YYYY (contoh: 20/05/1985), atau format tanggal Excel.";
            }
            throw new \Exception($errorMsg);
        }
        
        // Parse TMT dengan berbagai variasi header
        $tmtRaw = null;
        foreach ($row as $key => $value) {
            $keyLower = strtolower(trim($key));
            if (in_array($keyLower, [
                'tmt',
                'tmt (yyyy-mm-dd)',
                'tmt_',
                'tmt__',
            ]) || preg_match('/^tmt/i', $keyLower)) {
                $tmtRaw = $value;
                break;
            }
        }
        
        // Fallback ke pencarian langsung jika tidak ditemukan
        if ($tmtRaw === null) {
            $tmtRaw = $row['tmt']
                ?? $row['TMT']
                ?? $row['TMT (YYYY-MM-DD)']
                ?? $row['TANGGAL TMT']
                ?? null;
        }
        
        $tmt = $this->parseDate($tmtRaw);
        
        // Validasi manual jika TMT kosong atau tidak valid
        if (empty($tmt)) {
            $errorMsg = "TMT harus diisi";
            if ($tmtRaw !== null && $tmtRaw !== '') {
                $rawType = gettype($tmtRaw);
                $rawValue = is_object($tmtRaw) 
                    ? (method_exists($tmtRaw, '__toString') ? $tmtRaw->__toString() : 'Object') 
                    : (string) $tmtRaw;
                $errorMsg = "TMT tidak valid: '{$rawValue}' (tipe: {$rawType}). Format yang didukung: YYYY-MM-DD (contoh: 2020-07-01), DD/MM/YYYY (contoh: 01/07/2020), atau format tanggal Excel.";
            }
            throw new \Exception($errorMsg);
        }
        
        return new Guru([
            'nipy' => $row['nipy'] ?? $row['NIPY'] ?? null,
            'nama' => $row['nama'] ?? $row['Nama'] ?? null,
            'jenis_kelamin' => $row['jenis_kelamin'] ?? $row['Jenis Kelamin'] ?? null,
            'tempat_lahir' => $row['tempat_lahir'] ?? $row['Tempat Lahir'] ?? null,
            'tanggal_lahir' => $tanggalLahir,
            'tmt' => $tmt,
            'nik' => $row['nik'] ?? $row['NIK'] ?? null,
            'alamat' => $row['alamat'] ?? $row['Alamat'] ?? null,
            'no_hp' => $row['no_hp'] ?? $row['No. HP'] ?? null,
            'status' => $row['status'] ?? $row['Status'] ?? 'Aktif',
            'foto' => null, // Foto tidak diimport dari Excel, harus diupload manual
        ]);
    }

    public function rules(): array
    {
        return [
            'nipy' => 'nullable|unique:guru,nipy',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'tempat_lahir' => 'required',
            // tanggal_lahir dan tmt tidak divalidasi di rules() karena akan di-parse dan divalidasi manual di model()
            'nik' => 'required|unique:guru,nik',
            'status' => 'nullable|in:Aktif,Tidak Aktif,Cuti,Mutasi',
        ];
    }
    
    public function customValidationMessages(): array
    {
        return [
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid',
            'tmt.required' => 'TMT harus diisi',
            'tmt.date' => 'Format TMT tidak valid',
        ];
    }

    private function parseDate($date)
    {
        if ($date === null || $date === '') {
            return null;
        }

        // Jika sudah DateTime object (dari Excel), langsung format
        if ($date instanceof \DateTime || $date instanceof \DateTimeInterface) {
            return Carbon::instance($date)->format('Y-m-d');
        }
        
        // Jika sudah Carbon instance
        if ($date instanceof Carbon) {
            return $date->format('Y-m-d');
        }
        
        // Handle jika Excel mengembalikan sebagai objek dengan method tertentu
        if (is_object($date) && method_exists($date, 'format')) {
            try {
                $formatted = $date->format('Y-m-d');
                if ($formatted && $formatted !== '1970-01-01') {
                    return $formatted;
                }
            } catch (\Exception $e) {
                // Lanjut ke parsing biasa
            }
        }
        
        // Handle Excel date serial number (numeric)
        if (is_numeric($date)) {
            $numericValue = (float) $date;
            // Excel date range: 1 sampai sekitar 100000 (sekitar tahun 2174)
            if ($numericValue >= 1 && $numericValue <= 100000) {
                try {
                    // Coba parse sebagai Excel date
                    if (class_exists('\PhpOffice\PhpSpreadsheet\Shared\Date')) {
                        $excelDate = ExcelDate::excelToDateTimeObject($numericValue);
                        return Carbon::instance($excelDate)->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    // Jika gagal, lanjut ke parsing biasa
                }
            }
        }

        // Convert to string jika belum
        $dateString = (string) $date;
        
        // Trim whitespace
        $dateString = trim($dateString);
        
        // Jika kosong setelah trim
        if ($dateString === '') {
            return null;
        }

        // Jika sudah dalam format Y-m-d, langsung return
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
            return $dateString;
        }

        try {
            // Coba berbagai format tanggal umum
            $formats = [
                'Y-m-d',
                'd/m/Y',
                'd-m-Y',
                'Y/m/d',
                'd.m.Y',
                'Y.m.d',
                'd M Y',
                'd F Y',
                'Ymd',
                'm/d/Y', // Format US
                'm-d-Y',
                'd/m/y', // Format 2 digit tahun
                'd-m-y',
            ];

            foreach ($formats as $format) {
                try {
                    $parsed = Carbon::createFromFormat($format, $dateString);
                    if ($parsed && $parsed->year >= 1900 && $parsed->year <= 2100) {
                        return $parsed->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            // Coba parse dengan Carbon::parse (lebih fleksibel)
            try {
                $parsed = Carbon::parse($dateString);
                if ($parsed && $parsed->year >= 1900 && $parsed->year <= 2100) {
                    return $parsed->format('Y-m-d');
                }
            } catch (\Exception $e) {
                // Jika semua gagal, coba parse dengan strtotime
                $timestamp = strtotime($dateString);
                if ($timestamp !== false && $timestamp > 0) {
                    $parsedDate = date('Y-m-d', $timestamp);
                    // Validasi bahwa hasilnya masuk akal (tidak tahun 1970 atau terlalu jauh)
                    $year = (int) date('Y', $timestamp);
                    if ($parsedDate && $parsedDate !== '1970-01-01' && $year >= 1900 && $year <= 2100) {
                        return $parsedDate;
                    }
                }
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
    
    public function onFailure(Failure ...$failures)
    {
        // Handle validation failures
        foreach ($failures as $failure) {
            // Log atau handle failures jika diperlukan
        }
    }
}

