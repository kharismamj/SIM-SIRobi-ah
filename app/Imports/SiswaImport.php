<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Carbon\Carbon;

class SiswaImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    public function model(array $row)
    {
        // Debug: Log semua keys yang ada di row untuk troubleshooting
        // Uncomment baris di bawah jika perlu debugging
        // \Log::info('Row keys: ' . json_encode(array_keys($row)));
        
        // Cari kelas berdasarkan nama kelas (support berbagai format header)
        $kelasNama = $row['kelas'] ?? $row['Kelas'] ?? null;
        $kelas = null;
        if (!empty($kelasNama)) {
            $kelas = Kelas::where('nama_kelas', $kelasNama)->first();
        }
        
        // Auto-generate NISPP jika tidak ada di import
        $nispp = $row['nispp'] ?? $row['NISPP'] ?? null;
        if (empty($nispp)) {
            $allNispp = \App\Models\Siswa::whereNotNull('nispp')
                ->where('nispp', '!=', '')
                ->pluck('nispp')
                ->toArray();
            
            $maxNumber = 0;
            foreach ($allNispp as $existingNispp) {
                $number = (int) preg_replace('/[^0-9]/', '', $existingNispp);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
            
            $nextNumber = $maxNumber + 1;
            $nispp = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }
        
        // Parse tanggal lahir dengan berbagai variasi header
        // Cek semua kemungkinan nama kolom (case-insensitive)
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
                ?? $row['tanggal_lahir_']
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
                $errorMsg = "Tanggal lahir tidak valid: '{$rawValue}' (tipe: {$rawType}). Format yang didukung: YYYY-MM-DD (contoh: 2010-01-15), DD/MM/YYYY (contoh: 15/01/2010), atau format tanggal Excel.";
            }
            throw new \Exception($errorMsg);
        }
        
        // Parse tanggal diterima dengan berbagai variasi header
        // Cek semua kemungkinan nama kolom (case-insensitive)
        $tanggalDiterimaRaw = null;
        foreach ($row as $key => $value) {
            $keyLower = strtolower(trim($key));
            if (in_array($keyLower, [
                'tanggal_diterima',
                'tanggal diterima',
                'tanggal diterima (yyyy-mm-dd)',
                'tanggal_diterima_',
                'tanggal_diterima__',
            ]) || preg_match('/tanggal.*diterima/i', $keyLower)) {
                $tanggalDiterimaRaw = $value;
                break;
            }
        }
        
        // Fallback ke pencarian langsung jika tidak ditemukan
        if ($tanggalDiterimaRaw === null) {
            $tanggalDiterimaRaw = $row['tanggal_diterima']
                ?? $row['Tanggal Diterima']
                ?? $row['Tanggal Diterima (YYYY-MM-DD)']
                ?? $row['tanggal diterima']
                ?? $row['TANGGAL DITERIMA']
                ?? $row['tanggal_diterima_']
                ?? null;
        }
        
        $tanggalDiterima = $this->parseDate($tanggalDiterimaRaw);
        
        // Validasi manual jika tanggal diterima kosong atau tidak valid
        if (empty($tanggalDiterima)) {
            $errorMsg = "Tanggal diterima harus diisi";
            if ($tanggalDiterimaRaw !== null && $tanggalDiterimaRaw !== '') {
                $rawType = gettype($tanggalDiterimaRaw);
                $rawValue = is_object($tanggalDiterimaRaw) 
                    ? (method_exists($tanggalDiterimaRaw, '__toString') ? $tanggalDiterimaRaw->__toString() : 'Object') 
                    : (string) $tanggalDiterimaRaw;
                $errorMsg = "Tanggal diterima tidak valid: '{$rawValue}' (tipe: {$rawType}). Format yang didukung: YYYY-MM-DD (contoh: 2025-07-01), DD/MM/YYYY (contoh: 01/07/2025), atau format tanggal Excel.";
            }
            throw new \Exception($errorMsg);
        }
        
        return new Siswa([
            'nisn' => $row['nisn'] ?? $row['NISN'] ?? null,
            'nism' => $row['nism'] ?? $row['NISM'] ?? null,
            'nispp' => $nispp,
            'nik' => $row['nik'] ?? $row['NIK'] ?? null,
            'nama' => $row['nama'] ?? $row['Nama'] ?? null,
            'jenis_kelamin' => $row['jenis_kelamin'] ?? $row['Jenis Kelamin'] ?? null,
            'tempat_lahir' => $row['tempat_lahir'] ?? $row['Tempat Lahir'] ?? null,
            'tanggal_lahir' => $tanggalLahir,
            'tanggal_diterima' => $tanggalDiterima,
            'prov' => $row['provinsi'] ?? $row['Provinsi'] ?? null,
            'kab_ko' => $row['kabupaten_kota'] ?? $row['Kabupaten/Kota'] ?? $row['kabupaten/kota'] ?? null,
            'alamat' => $row['alamat'] ?? $row['Alamat'] ?? null,
            'no_hp' => $row['no_hp'] ?? $row['No. HP'] ?? null,
            'nama_ayah' => $row['nama_ayah'] ?? $row['Nama Ayah'] ?? null,
            'nama_ibu' => $row['nama_ibu'] ?? $row['Nama Ibu'] ?? null,
            'alergi' => $row['alergi'] ?? $row['Alergi'] ?? null,
            'penyakit_bawaan' => $row['penyakit_bawaan'] ?? $row['Penyakit Bawaan'] ?? null,
            'kelas_id' => $kelas ? $kelas->id : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nisn' => 'required|unique:siswa,nisn',
            'nism' => 'required|unique:siswa,nism',
            'nik' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'tempat_lahir' => 'required',
            // tanggal_lahir tidak divalidasi di rules() karena akan di-parse dan divalidasi manual di model()
            'nama_ayah' => 'required',
            'nama_ibu' => 'required',
            'alergi' => 'nullable',
            'penyakit_bawaan' => 'nullable',
        ];
    }
    
    public function customValidationMessages(): array
    {
        return [
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid',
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
        // Excel menyimpan tanggal sebagai angka serial (1 = 1900-01-01)
        if (is_numeric($date)) {
            $numericValue = (float) $date;
            // Excel date range: 1 sampai sekitar 100000 (sekitar tahun 2174)
            if ($numericValue >= 1 && $numericValue <= 100000) {
                try {
                    // Coba parse sebagai Excel date
                    if (class_exists('\PhpOffice\PhpSpreadsheet\Shared\Date')) {
                        $excelDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($numericValue);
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

