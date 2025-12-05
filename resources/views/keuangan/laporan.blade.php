<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - SIRobi'ah</title>
    <style>
        @page {
            margin: 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #f9f9f9;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }
        .summary-label {
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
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
        <h1>SISTEM INFORMASI SIROBI'AH</h1>
        <p>Laporan Keuangan</p>
        @if($tanggalAwal && $tanggalAkhir)
        <p>Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d F Y') }} - {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d F Y') }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 12%;">Tipe</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 15%;">Jenis</th>
                <th style="width: 18%;">Siswa</th>
                <th style="width: 10%;">Jumlah</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 5%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($keuangans as $keuangan)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $keuangan->tanggal ? \Carbon\Carbon::parse($keuangan->tanggal)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $keuangan->tipe }}</td>
                    <td>{{ $keuangan->kategori ?? '-' }}</td>
                    <td>{{ $keuangan->jenis ?? '-' }}</td>
                    <td>{{ $keuangan->siswa->nama ?? '-' }}</td>
                    <td class="text-right">
                        {{ $keuangan->tipe == 'Pemasukan' ? '+' : '-' }} 
                        Rp {{ number_format($keuangan->jumlah, 0, ',', '.') }}
                    </td>
                    <td>{{ $keuangan->status ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($keuangan->keterangan ?? '-', 20) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <div class="summary-row">
            <span class="summary-label">Total Pemasukan:</span>
            <span>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Total Pengeluaran:</span>
            <span>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row" style="border-top: 1px solid #000; padding-top: 10px; margin-top: 10px;">
            <span class="summary-label" style="font-size: 14px;">SALDO:</span>
            <span style="font-size: 14px; font-weight: bold;">
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <div style="margin-top: 60px;">
        <!-- Tanggal dan Lokasi -->
        <div style="text-align: right; margin-bottom: 40px;">
            <p>Tegal, {{ date('d F Y') }}</p>
        </div>
        
        <!-- Baris atas: Kepala Madrasah dan Bendahara -->
        <table style="width: 100%; border: none; margin-bottom: 20px;">
            <tr>
                <td style="width: 45%; text-align: center; border: none; vertical-align: top;">
                    <p style="margin-bottom: 50px; margin-top: 0;">Kepala Madrasah</p>
                    <p style="margin-top: 50px; min-height: 20px;">{{ $namaKepalaMadrasah ?? 'Kepala Madrasah' }}</p>
                </td>
                <td style="width: 10%; border: none;">&nbsp;</td>
                <td style="width: 45%; text-align: center; border: none; vertical-align: top;">
                    <p style="margin-bottom: 50px; margin-top: 0;">Bendahara</p>
                    <p style="margin-top: 50px; min-height: 20px;">{{ $bendahara ?? 'Bendahara' }}</p>
                </td>
            </tr>
        </table>
        
        <!-- Teks Menyetujui -->
        <div style="text-align: center; margin-top: 10px; margin-bottom: 30px;">
            <p style="font-weight: bold; font-size: 13px;">Menyetujui,</p>
        </div>
        
        <!-- Baris bawah: 2 kolom - Ketua Yayasan dan Bendahara Yayasan -->
        <table style="width: 100%; border: none; margin-top: 20px;">
            <tr>
                <td style="width: 45%; text-align: center; border: none; vertical-align: top;">
                    <p style="margin-bottom: 50px; margin-top: 0;">Ketua Yayasan</p>
                    <p style="margin-top: 50px; min-height: 20px;">{{ $ketuaYayasan ?? 'Hj. Nur Aulia' }}</p>
                </td>
                <td style="width: 10%; border: none;">&nbsp;</td>
                <td style="width: 45%; text-align: center; border: none; vertical-align: top;">
                    <p style="margin-bottom: 50px; margin-top: 0;">Bendahara Yayasan</p>
                    <p style="margin-top: 50px; min-height: 20px;">{{ $bendaharaYayasan ?? 'Hj. Heny Nuraeni' }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>

