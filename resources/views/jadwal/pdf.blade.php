<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal Pelajaran</title>
    <style>
        @page {
            margin: 10mm;
            size: A4 landscape;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin: 5px 0;
        }
        .header h2 {
            font-size: 12pt;
            font-weight: bold;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 8pt;
        }
        table td {
            font-size: 8pt;
        }
        .hari-col {
            font-weight: bold;
            width: 60px;
        }
        .waktu-col {
            width: 100px;
        }
        .jam-ke-col {
            width: 50px;
        }
        .mapel-col {
            width: auto;
        }
        .kelas-cell {
            padding: 2px;
            font-size: 7pt;
        }
        .kode-guru {
            font-weight: bold;
            padding: 3px 5px;
            border-radius: 3px;
            display: inline-block;
            min-width: 20px;
            text-align: center;
        }
        .legend {
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .legend h3 {
            font-size: 10pt;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .legend-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .legend-table th, .legend-table td {
            border: 1px solid #000;
            padding: 3px;
            font-size: 7pt;
            text-align: left;
        }
        .legend-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 8pt;
        }
        .footer-signature {
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>JADWAL PELAJARAN</h1>
        <h2>MADRASAH TSANAWIYAH ROBPAH TEGAL</h2>
        <h2>TAHUN AJARAN {{ date('Y') }}/{{ date('Y', strtotime('+1 year')) }}</h2>
    </div>

    @php
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        // Helper function to generate time slots
        function generateTimeSlots($config) {
            if (!$config) return [];
            
            $slots = [];
            $jamMulai = \Carbon\Carbon::parse($config->jam_mulai);
            $durasiMenit = $config->durasi_jam_pelajaran;
            $jumlahJam = $config->jumlah_jam_perhari;
            $waktuIstirahat = $config->waktu_istirahat ? \Carbon\Carbon::parse($config->waktu_istirahat) : null;
            $durasiIstirahat = $config->durasi_istirahat;
            
            $waktuTahfidz = $config->waktu_tahfidz ? \Carbon\Carbon::parse($config->waktu_tahfidz) : null;
            $durasiTahfidz = $config->durasi_tahfidz;
            
            $waktuDhuhaTadarus = $config->waktu_dhuha_tadarus ? \Carbon\Carbon::parse($config->waktu_dhuha_tadarus) : null;
            $durasiDhuhaTadarus = $config->durasi_dhuha_tadarus;
            
            $currentTime = $jamMulai->copy();
            $jamKe = 1;
            
            while ($jamKe <= $jumlahJam) {
                $waktuMulai = $currentTime->copy();
                
                // Check Dhuha + Tadarus
                if ($waktuDhuhaTadarus && $durasiDhuhaTadarus > 0 &&
                    $waktuMulai->format('H:i') === $waktuDhuhaTadarus->format('H:i')) {
                    $waktuSelesai = $waktuMulai->copy()->addMinutes($durasiDhuhaTadarus);
                    $slots[] = [
                        'jam_ke' => 'DHUHA-TADARUS',
                        'waktu' => $waktuMulai->format('H:i') . ' - ' . $waktuSelesai->format('H:i'),
                        'waktu_mulai' => $waktuMulai->format('H:i'),
                        'isKhusus' => true,
                        'jenis' => 'dhuha_tadarus'
                    ];
                    $currentTime = $waktuSelesai->copy();
                    continue;
                }
                
                // Check Tahfidz
                if ($waktuTahfidz && $durasiTahfidz > 0 &&
                    $waktuMulai->format('H:i') === $waktuTahfidz->format('H:i')) {
                    $waktuSelesai = $waktuMulai->copy()->addMinutes($durasiTahfidz);
                    $slots[] = [
                        'jam_ke' => 'TAHFIDZ',
                        'waktu' => $waktuMulai->format('H:i') . ' - ' . $waktuSelesai->format('H:i'),
                        'waktu_mulai' => $waktuMulai->format('H:i'),
                        'isKhusus' => true,
                        'jenis' => 'tahfidz'
                    ];
                    $currentTime = $waktuSelesai->copy();
                    continue;
                }
                
                // Check Istirahat
                if ($waktuIstirahat && $waktuMulai->format('H:i') === $waktuIstirahat->format('H:i')) {
                    $waktuSelesai = $waktuMulai->copy()->addMinutes($durasiIstirahat);
                    $slots[] = [
                        'jam_ke' => 'ISTIRAHAT',
                        'waktu' => $waktuMulai->format('H:i') . ' - ' . $waktuSelesai->format('H:i'),
                        'waktu_mulai' => $waktuMulai->format('H:i'),
                        'isIstirahat' => true
                    ];
                    $currentTime = $waktuSelesai->copy();
                    
                    // Add lesson after break
                    $waktuMulaiSetelah = $currentTime->copy();
                    $waktuSelesaiSetelah = $waktuMulaiSetelah->copy()->addMinutes($durasiMenit);
                    $slots[] = [
                        'jam_ke' => $jamKe,
                        'waktu' => $waktuMulaiSetelah->format('H:i') . ' - ' . $waktuSelesaiSetelah->format('H:i'),
                        'waktu_mulai' => $waktuMulaiSetelah->format('H:i'),
                        'isIstirahat' => false
                    ];
                    $currentTime = $waktuSelesaiSetelah->copy();
                    $jamKe++;
                    continue;
                }
                
                // Normal lesson
                $waktuSelesai = $currentTime->copy()->addMinutes($durasiMenit);
                $slots[] = [
                    'jam_ke' => $jamKe,
                    'waktu' => $waktuMulai->format('H:i') . ' - ' . $waktuSelesai->format('H:i'),
                    'waktu_mulai' => $waktuMulai->format('H:i'),
                    'isIstirahat' => false
                ];
                $currentTime = $waktuSelesai->copy();
                $jamKe++;
            }
            
            return $slots;
        }
        
        // Helper function to get jadwal for slot
        function getJadwalForSlot($allJadwals, $hari, $kelasId, $waktuMulai) {
            return $allJadwals->first(function($jadwal) use ($hari, $kelasId, $waktuMulai) {
                return $jadwal->hari === $hari && 
                       $jadwal->kelas_id == $kelasId && 
                       $jadwal->jam_mulai && 
                       substr($jadwal->jam_mulai, 0, 5) === $waktuMulai;
            });
        }
    @endphp

    @foreach($hariList as $hari)
        @php
            $config = $configs[$hari] ?? null;
            if (!$config) continue;
            $timeSlots = generateTimeSlots($config);
        @endphp
        
        @if(count($timeSlots) > 0)
        <table>
            <thead>
                <tr>
                    <th class="hari-col">HARI</th>
                    <th class="waktu-col">WAKTU</th>
                    <th class="jam-ke-col">JAM KE-</th>
                    <th class="mapel-col">MATA PELAJARAN</th>
                </tr>
            </thead>
            <tbody>
                @foreach($timeSlots as $slot)
                    @if(isset($slot['isIstirahat']) && $slot['isIstirahat'])
                        <tr>
                            <td class="hari-col"><strong>{{ $hari }}</strong></td>
                            <td>{{ $slot['waktu'] }}</td>
                            <td colspan="2" style="background-color: #fff3cd; font-weight: bold; text-align: center;">ISTIRAHAT</td>
                        </tr>
                    @elseif(isset($slot['isKhusus']))
                        @php
                            $label = $slot['jenis'] === 'tahfidz' ? 'TAHFIDZ' : 'DHUHA-TADARUS-ASMAUL HUSNA-MARS';
                            $bgColor = $slot['jenis'] === 'tahfidz' ? '#d1ecf1' : '#d4edda';
                        @endphp
                        <tr>
                            <td class="hari-col"><strong>{{ $hari }}</strong></td>
                            <td>{{ $slot['waktu'] }}</td>
                            <td colspan="2" style="background-color: {{ $bgColor }}; font-weight: bold; text-align: center;">{{ $label }}</td>
                        </tr>
                    @else
                        <tr>
                            <td class="hari-col"><strong>{{ $hari }}</strong></td>
                            <td>{{ $slot['waktu'] }}</td>
                            <td>{{ $slot['jam_ke'] }}</td>
                            <td>
                                <table style="width: 100%; border: none; margin: 0;">
                                    <tr>
                                        @foreach($kelas as $k)
                                            @php
                                                $jadwal = getJadwalForSlot($allJadwals, $hari, $k->id, $slot['waktu_mulai']);
                                            @endphp
                                            <td class="kelas-cell" style="border: 1px solid #ddd; padding: 2px;">
                                                <strong>{{ $k->nama_kelas }}</strong><br>
                                                @if($jadwal && $jadwal->guru && $jadwal->mapel)
                                                    @php
                                                        $guru = $gurus[$jadwal->guru_id] ?? null;
                                                        $kodeGuru = $guru && $guru->kode_guru ? $guru->kode_guru : '';
                                                        $mapel = $mapels[$jadwal->mapel_id] ?? null;
                                                        $kodeMapel = $mapel ? $mapel->kode_mapel : '';
                                                        $bgColor = isset($guruColors[$jadwal->guru_id]) ? $guruColors[$jadwal->guru_id] : '#ffffff';
                                                        $kodeGabungan = $kodeGuru . $kodeMapel;
                                                    @endphp
                                                    @if($kodeGabungan)
                                                        <span class="kode-guru" style="background-color: {{ $bgColor }};">
                                                            {{ $kodeGabungan }}
                                                        </span>
                                                    @endif
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
        @endif
    @endforeach

    <div class="legend">
        <h3>NAMA GURU</h3>
        <table class="legend-table">
            <thead>
                <tr>
                    <th style="width: 30px;">NO</th>
                    <th>NAMA GURU</th>
                    <th style="width: 80px;">KODE</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gurus as $index => $guru)
                    @if($guru->kode_guru)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $guru->nama }}</td>
                            <td style="text-align: center;">
                                <span class="kode-guru" style="background-color: {{ $guruColors[$guru->id] ?? '#ffffff' }};">
                                    {{ $guru->kode_guru }}
                                </span>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <h3 style="margin-top: 15px;">MATA PELAJARAN</h3>
        <table class="legend-table">
            <thead>
                <tr>
                    <th style="width: 30px;">NO</th>
                    <th>MATA PELAJARAN</th>
                    <th style="width: 80px;">KODE</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mapels as $mapel)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $mapel->nama_mapel }}</td>
                        <td style="text-align: center;">{{ $mapel->kode_mapel }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <div class="footer-signature">
            <p>Tegal, {{ date('d F Y') }}</p>
            <p style="margin-top: 50px;"><strong>Waka Kurikulum</strong></p>
            <p style="margin-top: 60px;"><strong>_________________________</strong></p>
        </div>
    </div>
</body>
</html>

