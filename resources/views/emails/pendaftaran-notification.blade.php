<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Pendaftaran Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #7A4988;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-top: none;
        }
        .info-box {
            background-color: white;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #7A4988;
            border-radius: 4px;
        }
        .label {
            font-weight: bold;
            color: #7A4988;
            display: inline-block;
            min-width: 150px;
        }
        .footer {
            background-color: #f0f0f0;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-radius: 0 0 5px 5px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #7A4988;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>🔔 Notifikasi Pendaftaran Baru</h2>
        <p>Madrasah Tsanawiyah Robi'ah</p>
    </div>
    
    <div class="content">
        <p>Halo Admin,</p>
        <p>Terdapat pendaftaran baru yang masuk ke sistem. Berikut detail pendaftaran:</p>
        
        <div class="info-box">
            <div><span class="label">Nama:</span> {{ $pendaftaran->nama }}</div>
            <div><span class="label">Jenis Pendaftaran:</span> {{ $pendaftaran->jenis_pendaftaran }}</div>
            @if($pendaftaran->kelas_daftar)
            <div><span class="label">Kelas:</span> Kelas {{ $pendaftaran->kelas_daftar }}</div>
            @endif
            <div><span class="label">NISN:</span> {{ $pendaftaran->nisn }}</div>
            <div><span class="label">NIK:</span> {{ $pendaftaran->nik }}</div>
            <div><span class="label">Jenis Kelamin:</span> {{ $pendaftaran->jenis_kelamin }}</div>
            <div><span class="label">Tempat, Tanggal Lahir:</span> {{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d F Y') }}</div>
            <div><span class="label">Alamat:</span> {{ $pendaftaran->alamat }}</div>
            @if($pendaftaran->alergi)
            <div><span class="label">Alergi:</span> {{ $pendaftaran->alergi }}</div>
            @endif
            @if($pendaftaran->penyakit_bawaan)
            <div><span class="label">Penyakit Bawaan:</span> {{ $pendaftaran->penyakit_bawaan }}</div>
            @endif
            @if($pendaftaran->ukuran_seragam)
            <div><span class="label">Ukuran Seragam:</span> {{ $pendaftaran->ukuran_seragam }}</div>
            @endif
            @if($pendaftaran->tau_dari_mana)
            <div><span class="label">Tau dari mana:</span> {{ $pendaftaran->tau_dari_mana }}</div>
            @endif
        </div>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #7A4988;">Data Orang Tua</h3>
            <div><span class="label">Nama Ayah:</span> {{ $pendaftaran->nama_ayah }}</div>
            @if($pendaftaran->pekerjaan_ayah)
            <div><span class="label">Pekerjaan Ayah:</span> {{ $pendaftaran->pekerjaan_ayah }}</div>
            @endif
            @if($pendaftaran->no_hp_ayah)
            <div><span class="label">No. HP Ayah:</span> {{ $pendaftaran->no_hp_ayah }}</div>
            @endif
            <div><span class="label">Nama Ibu:</span> {{ $pendaftaran->nama_ibu }}</div>
            @if($pendaftaran->pekerjaan_ibu)
            <div><span class="label">Pekerjaan Ibu:</span> {{ $pendaftaran->pekerjaan_ibu }}</div>
            @endif
            @if($pendaftaran->no_hp_ibu)
            <div><span class="label">No. HP Ibu:</span> {{ $pendaftaran->no_hp_ibu }}</div>
            @endif
        </div>
        
        @if($pendaftaran->asal_sekolah)
        <div class="info-box">
            <div><span class="label">Asal Sekolah:</span> {{ $pendaftaran->asal_sekolah }}</div>
        </div>
        @endif
        
        <div class="info-box">
            <div><span class="label">Tanggal Daftar:</span> {{ $pendaftaran->created_at->format('d F Y H:i') }}</div>
            <div><span class="label">Status:</span> {{ $pendaftaran->status ?? 'Baru' }}</div>
        </div>
        
        <p style="margin-top: 20px;">
            <strong>Catatan:</strong> Bukti transfer pendaftaran telah diupload dan dapat dilihat di sistem.
        </p>
        
        <p style="margin-top: 20px;">
            Silakan login ke sistem untuk melihat detail lengkap dan memverifikasi pendaftaran ini.
        </p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis dari sistem SIRobi'ah</p>
        <p>Madrasah Tsanawiyah Robi'ah</p>
        <p>Jl. Blanak No. 16 RT 07 RW 02 Kelurahan Tegalsari, Kecamatan Tegal Barat, Kota Tegal</p>
    </div>
</body>
</html>

