<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Mutasi Keluar - SIRobi'ah</title>
    <style>
        @page {
            margin: 10mm;
            size: F4;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            line-height: 1;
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
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin: 10px 0 0 0;
            text-transform: uppercase;
            line-height: 1;
        }
        .no-surat {
            text-align: center;
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 11pt;
            line-height: 1;
        }
        .content {
            text-align: justify;
            margin-bottom: 8px;
        }
        .content p {
            margin-bottom: 5px;
            text-indent: 50px;
            line-height: 1;
        }
        .data-siswa {
            margin: 8px 0;
            padding-left: 0;
        }
        .data-siswa table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-siswa table td {
            padding: 2px 10px;
            vertical-align: top;
            line-height: 1;
        }
        .data-siswa table td:first-child {
            width: 180px;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
        }
        .signature {
            margin-top: 40px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            padding-top: 3px;
            width: 250px;
            margin-left: auto;
        }
        .signature-name {
            font-weight: bold;
            margin-top: 5px;
        }
        .signature-role {
            font-size: 11pt;
        }
        .nipy {
            margin-top: 5px;
            font-size: 11pt;
        }
    </style>
</head>
<body>
    <!-- Kop Surat -->
    <div class="kop-surat">
        @if($kopSuratBase64 && $kopSuratMime)
            <img src="data:{{ $kopSuratMime }};base64,{{ $kopSuratBase64 }}" alt="Kop Surat" style="max-width: 100%; height: auto;">
        @else
            <p style="text-align: center; font-size: 10pt; color: #999; border: 1px dashed #ccc; padding: 20px;">
                [Silakan simpan gambar kop surat di: public/images/kop-surat/kop-surat.png atau kop-surat.jpg]
            </p>
        @endif
    </div>

    <div class="title">
        SURAT KETERANGAN MUTASI KELUAR
    </div>

    <div class="no-surat">
        <p>Nomor: ..........................</p>
    </div>

    <div class="content">
        <p>
            Yang bertanda tangan di bawah ini, Kepala Madrasah Tsanawiyah Robi'ah Kota Tegal, menerangkan bahwa:
        </p>
    </div>

    <div class="data-siswa">
        <table>
            <tr>
                <td>Nama</td>
                <td>: {{ $siswa->nama }}</td>
            </tr>
            <tr>
                <td>NISN</td>
                <td>: {{ $siswa->nisn }}</td>
            </tr>
            <tr>
                <td>NISM</td>
                <td>: {{ $siswa->nism ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>: {{ $ttl }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: {{ $siswa->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td>Kelas Terakhir</td>
                <td>: {{ $kelasTerakhir }}</td>
            </tr>
            <tr>
                <td>Tahun Pelajaran</td>
                <td>: {{ $tahunPelajaran }}</td>
            </tr>
            <tr>
                <td>Alamat Siswa</td>
                <td>: {{ $siswa->alamat ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="content">
        <p>
            Berdasarkan permohonan orang tua/wali siswa, bahwa yang bersangkutan mengajukan permohonan pindah sekolah dari Madrasah Tsanawiyah Robi'ah Kota Tegal ke sekolah tujuan <strong>{{ $mutasi->sekolah_tujuan ?? '-' }}</strong>. Adapun alasan perpindahan adalah untuk <strong>{{ $mutasi->alasan_pindah ?? '-' }}</strong>.
        </p>
        
        <p>
            Dengan ini kami memberikan persetujuan mutasi keluar dan menerbitkan surat keterangan mutasi ini agar dapat dipergunakan sebagaimana mestinya.
        </p>
    </div>

    <div class="footer">
        <p style="margin-bottom: 0;">Tegal, {{ $tanggalCetak }}</p>
        <p style="margin-top: 0; margin-bottom: 0;">Kepala Madrasah</p>
        <div class="signature">
            <div class="signature-line"></div>
            <div class="signature-name">{{ $namaKepalaMadrasah }}</div>
            @if($nipyKepalaMadrasah)
            <div class="nipy">NIPY. {{ $nipyKepalaMadrasah }}</div>
            @else
            <div class="nipy">NIPY. ..........................</div>
            @endif
        </div>
    </div>
</body>
</html>
