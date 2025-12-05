<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raport Siswa - SIRobi'ah</title>
    <style>
        @page {
            margin: 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }
        .kop-surat {
            text-align: center;
            margin-bottom: 10px;
            width: 100%;
            overflow: hidden;
        }
        .kop-surat img {
            max-width: 100%;
            width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
            object-fit: contain;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
        }
        .info-section {
            margin-bottom: 15px;
        }
        .info-row {
            display: flex;
            margin-bottom: 5px;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
        }
        .info-value {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 15px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            font-size: 10px;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-left {
            text-align: left;
        }
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: flex-start;
        }
        .signature {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            margin-top: 50px;
        }
        .deskripsi {
            font-size: 9px;
            text-align: left;
            padding: 3px;
        }
    </style>
</head>
<body>
    <!-- Kop Surat -->
    @if(isset($kopSuratBase64) && $kopSuratBase64)
    <div class="kop-surat">
        <img src="data:{{ $kopSuratMime }};base64,{{ $kopSuratBase64 }}" alt="Kop Surat">
    </div>
    @endif

    <div class="header">
        @php
            $judulLines = explode("\n", $config->judul_raport ?? "SISTEM INFORMASI SIROBI'AH\nRAPORT SISWA");
        @endphp
        @foreach($judulLines as $index => $line)
            @if($index === 0)
                <h1>{{ trim($line) }}</h1>
            @else
                <h2>{{ trim($line) }}</h2>
            @endif
        @endforeach
        <p style="margin: 5px 0;">Tahun Ajaran {{ $raport->tahun_ajaran }} - Semester {{ $raport->semester }}</p>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Nama Siswa:</div>
            <div class="info-value"><strong>{{ $raport->siswa->nama }}</strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">NISN:</div>
            <div class="info-value">{{ $raport->siswa->nisn }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">NISM:</div>
            <div class="info-value">{{ $raport->siswa->nism }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Kelas:</div>
            <div class="info-value">{{ $raport->kelas->nama_kelas }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Raport:</div>
            <div class="info-value">{{ $raport->tanggal_raport ? \Carbon\Carbon::parse($raport->tanggal_raport)->format('d F Y') : '-' }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">No</th>
                <th rowspan="2" style="width: 18%;">Mata Pelajaran</th>
                <th colspan="5" style="width: 30%;">Nilai</th>
                <th rowspan="2" style="width: 8%;">Nilai Akhir</th>
                <th rowspan="2" style="width: 6%;">Predikat</th>
                <th rowspan="2" style="width: 35%;">Deskripsi</th>
            </tr>
            <tr>
                <th>Tugas</th>
                <th>Ulangan</th>
                <th>Praktik</th>
                <th>UTS</th>
                <th>UAS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($raport->nilai as $nilai)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-left">{{ $nilai->mapel->nama_mapel }}</td>
                    <td>{{ $nilai->nilai_tugas ? number_format($nilai->nilai_tugas, 2) : '-' }}</td>
                    <td>{{ $nilai->nilai_ulangan ? number_format($nilai->nilai_ulangan, 2) : '-' }}</td>
                    <td>{{ $nilai->nilai_praktik ? number_format($nilai->nilai_praktik, 2) : '-' }}</td>
                    <td>{{ $nilai->nilai_uts ? number_format($nilai->nilai_uts, 2) : '-' }}</td>
                    <td>{{ $nilai->nilai_uas ? number_format($nilai->nilai_uas, 2) : '-' }}</td>
                    <td><strong>{{ $nilai->nilai_akhir ? number_format($nilai->nilai_akhir, 2) : '-' }}</strong></td>
                    <td>
                        @if($nilai->predikat)
                            <strong>{{ $nilai->predikat }}</strong>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-left deskripsi">{{ $nilai->deskripsi_nilai ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($raport->catatan_wali_kelas || $raport->saran)
    <div style="margin-top: 20px;">
        @if($raport->catatan_wali_kelas)
        <div style="margin-bottom: 10px;">
            <strong>Catatan Wali Kelas:</strong><br>
            <div style="padding: 5px; border: 1px solid #000; min-height: 40px;">
                {{ $raport->catatan_wali_kelas }}
            </div>
        </div>
        @endif
        
        @if($raport->saran)
        <div>
            <strong>Saran:</strong><br>
            <div style="padding: 5px; border: 1px solid #000; min-height: 40px;">
                {{ $raport->saran }}
            </div>
        </div>
        @endif
    </div>
    @endif

    <div class="footer">
        <div class="signature">
            <div class="signature-line">
                <strong>Wali Kelas</strong><br>
                <br><br>
                <strong>{{ $raport->kelas->waliKelas->nama ?? '_________________' }}</strong><br>
                <span>NIPY: {{ $raport->kelas->waliKelas->nipy ?? '-' }}</span>
            </div>
        </div>
    </div>

    <div style="margin-top: 20px; text-align: center; font-size: 9px;">
        <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>

