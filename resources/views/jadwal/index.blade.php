@extends('layouts.app')

@section('title', 'Jadwal - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-calendar3 me-2"></i>Jadwal</h2>
    <a href="{{ route('jadwal.download-pdf') }}" class="btn btn-lilac" target="_blank">
        <i class="bi bi-file-pdf me-2"></i>Download PDF
    </a>
</div>

<!-- Configuration Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Konfigurasi Jadwal</h5>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs mb-3" id="configTabs" role="tablist">
            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $index => $hari)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $index === 0 ? 'active' : '' }}" id="{{ strtolower($hari) }}-tab" data-bs-toggle="tab" data-bs-target="#{{ strtolower($hari) }}" type="button" role="tab">
                    {{ $hari }}
                </button>
            </li>
            @endforeach
        </ul>
        <div class="tab-content" id="configTabContent">
            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $index => $hari)
            @php
                $config = $configs[$hari] ?? null;
            @endphp
            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="{{ strtolower($hari) }}" role="tabpanel">
                @if(Auth::user()->canEdit())
                <form method="POST" action="{{ route('jadwal.config.save') }}" class="row g-3">
                    @csrf
                    <input type="hidden" name="hari" value="{{ $hari }}">
                    <div class="col-md-3">
                        <label for="jam_mulai_{{ strtolower($hari) }}" class="form-label">Jam Mulai</label>
                        <input type="time" class="form-control" id="jam_mulai_{{ strtolower($hari) }}" name="jam_mulai" value="{{ $config ? \Carbon\Carbon::parse($config->jam_mulai)->format('H:i') : '07:00' }}" required>
                    </div>
                    <div class="col-md-2">
                        <label for="durasi_jam_{{ strtolower($hari) }}" class="form-label">Durasi Jam (menit)</label>
                        <input type="number" class="form-control" id="durasi_jam_{{ strtolower($hari) }}" name="durasi_jam_pelajaran" value="{{ $config ? $config->durasi_jam_pelajaran : 35 }}" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label for="durasi_istirahat_{{ strtolower($hari) }}" class="form-label">Durasi Istirahat (menit)</label>
                        <input type="number" class="form-control" id="durasi_istirahat_{{ strtolower($hari) }}" name="durasi_istirahat" value="{{ $config ? $config->durasi_istirahat : 20 }}" min="0" required>
                    </div>
                    <div class="col-md-2">
                        <label for="jumlah_jam_{{ strtolower($hari) }}" class="form-label">Jumlah Jam/Hari</label>
                        <input type="number" class="form-control" id="jumlah_jam_{{ strtolower($hari) }}" name="jumlah_jam_perhari" value="{{ $config ? $config->jumlah_jam_perhari : 8 }}" min="1" max="12" required>
                    </div>
                    <div class="col-md-2">
                        <label for="waktu_istirahat_{{ strtolower($hari) }}" class="form-label">Waktu Istirahat</label>
                        <input type="time" class="form-control" id="waktu_istirahat_{{ strtolower($hari) }}" name="waktu_istirahat" value="{{ $config && $config->waktu_istirahat ? \Carbon\Carbon::parse($config->waktu_istirahat)->format('H:i') : '' }}">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="aktif_{{ strtolower($hari) }}" name="aktif" {{ $config && $config->aktif ? 'checked' : '' }}>
                            <label class="form-check-label" for="aktif_{{ strtolower($hari) }}">Aktif</label>
                        </div>
                    </div>
                    <div class="col-12"><hr class="my-3"></div>
                    <div class="col-md-12"><h6 class="text-muted">Konfigurasi Khusus</h6></div>
                    <div class="col-md-3">
                        <label for="waktu_tahfidz_{{ strtolower($hari) }}" class="form-label">Waktu Tahfidz</label>
                        <input type="time" class="form-control" id="waktu_tahfidz_{{ strtolower($hari) }}" name="waktu_tahfidz" value="{{ $config && $config->waktu_tahfidz ? \Carbon\Carbon::parse($config->waktu_tahfidz)->format('H:i') : '' }}">
                    </div>
                    <div class="col-md-2">
                        <label for="durasi_tahfidz_{{ strtolower($hari) }}" class="form-label">Durasi Tahfidz (menit)</label>
                        <input type="number" class="form-control" id="durasi_tahfidz_{{ strtolower($hari) }}" name="durasi_tahfidz" value="{{ $config ? $config->durasi_tahfidz : '' }}" min="1">
                    </div>
                    <div class="col-md-3">
                        <label for="waktu_dhuha_tadarus_{{ strtolower($hari) }}" class="form-label">Waktu Dhuha + Tadarus</label>
                        <input type="time" class="form-control" id="waktu_dhuha_tadarus_{{ strtolower($hari) }}" name="waktu_dhuha_tadarus" value="{{ $config && $config->waktu_dhuha_tadarus ? \Carbon\Carbon::parse($config->waktu_dhuha_tadarus)->format('H:i') : '' }}">
                    </div>
                    <div class="col-md-2">
                        <label for="durasi_dhuha_tadarus_{{ strtolower($hari) }}" class="form-label">Durasi Dhuha+Tadarus (menit)</label>
                        <input type="number" class="form-control" id="durasi_dhuha_tadarus_{{ strtolower($hari) }}" name="durasi_dhuha_tadarus" value="{{ $config ? $config->durasi_dhuha_tadarus : '' }}" min="1">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-lilac"><i class="bi bi-save me-2"></i>Simpan Konfigurasi</button>
                    </div>
                </form>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Anda hanya dapat melihat konfigurasi jadwal. Untuk mengubah konfigurasi, akun Anda harus terhubung dengan data guru.
                    </div>
                @endif
            </div>
            @endforeach
        </div>
        
        <!-- Copy Configuration -->
        @if(Auth::user()->canEdit())
        <div class="mt-4 border-top pt-3">
            <h6 class="mb-3">Salin Konfigurasi</h6>
            <form method="POST" action="{{ route('jadwal.config.copy') }}" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label for="hari_sumber" class="form-label">Dari Hari</label>
                    <select class="form-select" id="hari_sumber" name="hari_sumber" required>
                        <option value="">Pilih Hari</option>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                        <option value="{{ $h }}">{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ke Hari (bisa pilih beberapa)</label>
                    <div class="d-flex gap-3">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="hari_tujuan[]" value="{{ $h }}" id="copy_{{ strtolower($h) }}">
                            <label class="form-check-label" for="copy_{{ strtolower($h) }}">{{ $h }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary"><i class="bi bi-copy me-2"></i>Salin</button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>

<!-- Timetable View -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-calendar-week me-2"></i>Tabel Jadwal</h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="select_hari_tabel" class="form-label">Pilih Hari</label>
            <select class="form-select" id="select_hari_tabel" style="max-width: 200px;">
                <option value="">Pilih Hari</option>
                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                <option value="{{ $h }}">{{ $h }}</option>
                @endforeach
            </select>
        </div>
        <div id="timetable-container">
            <p class="text-muted text-center">Pilih hari untuk menampilkan jadwal</p>
        </div>
        <div class="mt-3 text-end" id="save-jadwal-container" style="display: none;">
            <button type="button" class="btn btn-lilac btn-lg" id="btn-save-jadwal">
                <i class="bi bi-save me-2"></i>Simpan Jadwal
            </button>
        </div>
    </div>
</div>

<!-- Filter Card (Original) -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('jadwal.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                <select class="form-select" id="mapel_id" name="mapel_id">
                    <option value="">Semua Mapel</option>
                    @foreach($mapels as $m)
                        <option value="{{ $m->id }}" {{ request('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="guru_id" class="form-label">Guru</label>
                <select class="form-select" id="guru_id" name="guru_id">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="hari" class="form-label">Hari</label>
                <select class="form-select" id="hari" name="hari">
                    <option value="">Semua Hari</option>
                    <option value="Senin" {{ request('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                    <option value="Selasa" {{ request('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                    <option value="Rabu" {{ request('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                    <option value="Kamis" {{ request('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                    <option value="Jumat" {{ request('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                    <option value="Sabtu" {{ request('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead><tr><th>No</th><th>Hari</th><th>Kelas</th><th>Mapel</th><th>Guru</th><th>Waktu</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $jadwal->hari }}</td>
                        <td>{{ $jadwal->kelas->nama_kelas }}</td>
                        <td>{{ $jadwal->mapel->nama_mapel }}</td>
                        <td>{{ $jadwal->guru->nama }}</td>
                        <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                        <td>
                            <a href="{{ route('jadwal.show', $jadwal) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="bi bi-eye"></i></a>
                            @if(Auth::user()->canEdit())
                                <a href="{{ route('jadwal.edit', $jadwal) }}" class="btn btn-sm btn-warning text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Make pagination arrows much smaller in jadwal page - very aggressive */
    .jadwal-pagination .pagination .page-item:first-child,
    .jadwal-pagination .pagination .page-item:last-child {
        font-size: 0.4rem !important;
    }
    .jadwal-pagination .pagination .page-item:first-child .page-link,
    .jadwal-pagination .pagination .page-item:last-child .page-link {
        padding: 0.1rem 0.2rem !important;
        font-size: 0.35rem !important;
        line-height: 1 !important;
        min-width: 24px !important;
        max-width: 24px !important;
        width: 24px !important;
        height: 24px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        overflow: hidden !important;
    }
    .jadwal-pagination .pagination .page-item:first-child .page-link span,
    .jadwal-pagination .pagination .page-item:last-child .page-link span,
    .jadwal-pagination .pagination .page-item:first-child .page-link span[aria-hidden="true"],
    .jadwal-pagination .pagination .page-item:last-child .page-link span[aria-hidden="true"] {
        font-size: 0.3rem !important;
        transform: scale(0.4) !important;
        display: inline-block !important;
        line-height: 1 !important;
        margin: 0 !important;
        padding: 0 !important;
        width: auto !important;
        height: auto !important;
    }
    .jadwal-pagination .pagination .page-item:first-child .page-link *,
    .jadwal-pagination .pagination .page-item:last-child .page-link * {
        font-size: 0.3rem !important;
        transform: scale(0.4) !important;
    }
</style>
@endpush

@push('scripts')
<script>
const kelasData = @json($kelas);
const mapelsData = @json($mapels);
const gurusData = @json($gurus);
const configsData = @json($configsForJs);
const jadwalsData = @json($allJadwals);

// Temporary storage for jadwal changes (not saved to database yet)
let tempJadwalData = {};

// Get existing jadwal for a specific day, class, and time
function getJadwalForSlot(hari, kelasId, jamMulai) {
    // Convert jamMulai to match database format (H:i:s)
    const timeToMatch = jamMulai.includes(':') ? jamMulai + ':00' : jamMulai;
    return jadwalsData.find(j => {
        const jadwalTime = j.jam_mulai ? j.jam_mulai.substring(0, 5) : '';
        const matchTime = timeToMatch.substring(0, 5);
        return j.hari === hari && 
               j.kelas_id == kelasId && 
               jadwalTime === matchTime;
    });
}

// Generate time slots based on configuration
function generateTimeSlots(config) {
    if (!config) return [];
    
    const slots = [];
    // Handle time format - could be H:i:s or H:i
    const jamMulaiStr = config.jam_mulai ? config.jam_mulai.substring(0, 5) : '07:00';
    const jamMulai = new Date('2000-01-01 ' + jamMulaiStr);
    const durasiMenit = config.durasi_jam_pelajaran;
    const jumlahJam = config.jumlah_jam_perhari;
    const waktuIstirahatStr = config.waktu_istirahat ? config.waktu_istirahat.substring(0, 5) : null;
    const waktuIstirahat = waktuIstirahatStr ? new Date('2000-01-01 ' + waktuIstirahatStr) : null;
    const durasiIstirahat = config.durasi_istirahat || 0;
    
    // Tahfidz configuration
    const waktuTahfidzStr = config.waktu_tahfidz ? config.waktu_tahfidz.substring(0, 5) : null;
    const waktuTahfidz = waktuTahfidzStr ? new Date('2000-01-01 ' + waktuTahfidzStr) : null;
    const durasiTahfidz = config.durasi_tahfidz || 0;
    
    // Dhuha + Tadarus configuration
    const waktuDhuhaTadarusStr = config.waktu_dhuha_tadarus ? config.waktu_dhuha_tadarus.substring(0, 5) : null;
    const waktuDhuhaTadarus = waktuDhuhaTadarusStr ? new Date('2000-01-01 ' + waktuDhuhaTadarusStr) : null;
    const durasiDhuhaTadarus = config.durasi_dhuha_tadarus || 0;
    
    // Helper function to compare time strings (HH:mm format)
    function timeMatches(time1, time2) {
        if (!time1 || !time2) return false;
        const t1 = time1.substring(0, 5);
        const t2 = time2.substring(0, 5);
        return t1 === t2;
    }
    
    // Helper function to format time to HH:mm
    function formatTime(date) {
        return date.toTimeString().substring(0, 5);
    }
    
    let currentTime = new Date(jamMulai);
    let jamKe = 1;
    
    while (jamKe <= jumlahJam) {
        const waktuMulai = new Date(currentTime);
        const waktuMulaiStr = formatTime(waktuMulai);
        
        // Check if current time matches break time FIRST (before other special times)
        if (waktuIstirahatStr && timeMatches(waktuMulaiStr, waktuIstirahatStr)) {
            // This is break time
            const waktuSelesaiIstirahat = new Date(waktuMulai);
            waktuSelesaiIstirahat.setMinutes(waktuSelesaiIstirahat.getMinutes() + durasiIstirahat);
            
            slots.push({
                jam_ke: 'ISTIRAHAT',
                waktu: waktuMulaiStr + ' - ' + formatTime(waktuSelesaiIstirahat),
                waktu_mulai: waktuMulaiStr,
                waktu_selesai: formatTime(waktuSelesaiIstirahat),
                isIstirahat: true
            });
            
            // Set current time to after break (istirahat selesai)
            currentTime = new Date(waktuSelesaiIstirahat);
            
            // Add the lesson that starts after break
            const waktuMulaiSetelahIstirahat = new Date(currentTime);
            const waktuSelesaiSetelahIstirahat = new Date(currentTime);
            waktuSelesaiSetelahIstirahat.setMinutes(waktuSelesaiSetelahIstirahat.getMinutes() + durasiMenit);
            
            slots.push({
                jam_ke: jamKe,
                waktu: formatTime(waktuMulaiSetelahIstirahat) + ' - ' + formatTime(waktuSelesaiSetelahIstirahat),
                waktu_mulai: formatTime(waktuMulaiSetelahIstirahat),
                waktu_selesai: formatTime(waktuSelesaiSetelahIstirahat),
                isIstirahat: false
            });
            
            // Move to next lesson time (after the lesson that comes after break)
            currentTime.setMinutes(currentTime.getMinutes() + durasiMenit);
            jamKe++;
            continue;
        }
        
        // Check if current time matches Dhuha + Tadarus time
        if (waktuDhuhaTadarusStr && durasiDhuhaTadarus > 0 &&
            timeMatches(waktuMulaiStr, waktuDhuhaTadarusStr)) {
            // This is Dhuha + Tadarus time
            const waktuSelesaiDhuhaTadarus = new Date(waktuMulai);
            waktuSelesaiDhuhaTadarus.setMinutes(waktuSelesaiDhuhaTadarus.getMinutes() + durasiDhuhaTadarus);
            
            slots.push({
                jam_ke: 'DHUHA-TADARUS',
                waktu: waktuMulaiStr + ' - ' + formatTime(waktuSelesaiDhuhaTadarus),
                waktu_mulai: waktuMulaiStr,
                waktu_selesai: formatTime(waktuSelesaiDhuhaTadarus),
                isIstirahat: false,
                isKhusus: true,
                jenis: 'dhuha_tadarus'
            });
            
            // Set current time to after Dhuha + Tadarus
            currentTime = new Date(waktuSelesaiDhuhaTadarus);
            // Continue to next iteration to add the lesson after Dhuha + Tadarus
            continue;
        }
        
        // Check if current time matches Tahfidz time
        if (waktuTahfidzStr && durasiTahfidz > 0 &&
            timeMatches(waktuMulaiStr, waktuTahfidzStr)) {
            // This is Tahfidz time
            const waktuSelesaiTahfidz = new Date(waktuMulai);
            waktuSelesaiTahfidz.setMinutes(waktuSelesaiTahfidz.getMinutes() + durasiTahfidz);
            
            slots.push({
                jam_ke: 'TAHFIDZ',
                waktu: waktuMulaiStr + ' - ' + formatTime(waktuSelesaiTahfidz),
                waktu_mulai: waktuMulaiStr,
                waktu_selesai: formatTime(waktuSelesaiTahfidz),
                isIstirahat: false,
                isKhusus: true,
                jenis: 'tahfidz'
            });
            
            // Set current time to after Tahfidz
            currentTime = new Date(waktuSelesaiTahfidz);
            // Continue to next iteration to add the lesson after Tahfidz
            continue;
        }
        
        // This is a normal lesson slot
        const waktuSelesai = new Date(currentTime);
        waktuSelesai.setMinutes(waktuSelesai.getMinutes() + durasiMenit);
        const waktuSelesaiStr = formatTime(waktuSelesai);
        
        // Add the lesson slot
        slots.push({
            jam_ke: jamKe,
            waktu: waktuMulaiStr + ' - ' + waktuSelesaiStr,
            waktu_mulai: waktuMulaiStr,
            waktu_selesai: waktuSelesaiStr,
            isIstirahat: false
        });
        
        // Move to next lesson time
        currentTime.setMinutes(currentTime.getMinutes() + durasiMenit);
        jamKe++;
    }
    
    return slots;
}

// Render timetable
function renderTimetable(hari) {
    const config = configsData[hari];
    if (!config) {
        document.getElementById('timetable-container').innerHTML = 
            '<p class="text-danger text-center">Konfigurasi untuk hari ' + hari + ' belum dibuat. Silakan buat konfigurasi terlebih dahulu.</p>';
        return;
    }
    
    const timeSlots = generateTimeSlots(config);
    if (timeSlots.length === 0) {
        document.getElementById('timetable-container').innerHTML = 
            '<p class="text-muted text-center">Tidak ada slot waktu yang tersedia</p>';
        return;
    }
    
    let html = '<div class="table-responsive"><table class="table table-bordered table-sm" style="font-size: 0.85rem;">';
    html += '<thead><tr>';
    html += '<th style="width: 100px;">HARI</th>';
    html += '<th style="width: 120px;">WAKTU</th>';
    html += '<th style="width: 80px;">JAM KE-</th>';
    html += '<th>MATA PELAJARAN</th>';
    html += '</tr></thead>';
    html += '<tbody>';
    
    timeSlots.forEach(slot => {
        if (slot.isIstirahat) {
            html += '<tr class="table-warning">';
            html += '<td class="fw-bold">' + hari + '</td>';
            html += '<td>' + slot.waktu + '</td>';
            html += '<td colspan="2" class="text-center fw-bold">ISTIRAHAT</td>';
            html += '</tr>';
        } else if (slot.isKhusus) {
            // Special slots (Tahfidz, Dhuha+Tadarus)
            const labelKhusus = slot.jenis === 'tahfidz' ? 'TAHFIDZ' : 'DHUHA-TADARUS-ASMAUL HUSNA-MARS';
            const classKhusus = slot.jenis === 'tahfidz' ? 'table-info' : 'table-success';
            html += '<tr class="' + classKhusus + '">';
            html += '<td class="fw-bold">' + hari + '</td>';
            html += '<td>' + slot.waktu + '</td>';
            html += '<td colspan="2" class="text-center fw-bold">' + labelKhusus + '</td>';
            html += '</tr>';
        } else {
            html += '<tr>';
            html += '<td class="fw-bold">' + hari + '</td>';
            html += '<td>' + slot.waktu + '</td>';
            html += '<td class="text-center">' + slot.jam_ke + '</td>';
            html += '<td>';
            html += '<div class="row g-2">';
            
            kelasData.forEach(kelas => {
                const existingJadwal = getJadwalForSlot(hari, kelas.id, slot.waktu_mulai);
                html += '<div class="col-md-3">';
                html += '<label class="form-label small fw-bold">' + kelas.nama_kelas + '</label>';
                html += '<select class="form-select form-select-sm jadwal-select" ';
                html += 'data-hari="' + hari + '" ';
                html += 'data-jam-ke="' + slot.jam_ke + '" ';
                html += 'data-kelas-id="' + kelas.id + '" ';
                html += 'data-waktu-mulai="' + slot.waktu_mulai + '">';
                html += '<option value="">- Pilih -</option>';
                
                // Show mapel with their assigned guru only
                mapelsData.forEach(mapel => {
                    // Only show mapel if it has an assigned guru
                    if (mapel.guru_id && mapel.guru) {
                        const selected = existingJadwal && existingJadwal.guru_id == mapel.guru_id && existingJadwal.mapel_id == mapel.id ? 'selected' : '';
                        html += '<option value="' + mapel.id + '_' + mapel.guru_id + '" ' + selected + '>';
                        html += mapel.nama_mapel + ' - ' + mapel.guru.nama;
                        html += '</option>';
                    }
                });
                
                html += '</select>';
                html += '</div>';
            });
            
            html += '</div>';
            html += '</td>';
            html += '</tr>';
        }
    });
    
    html += '</tbody></table></div>';
    document.getElementById('timetable-container').innerHTML = html;
    
    // Show save button
    document.getElementById('save-jadwal-container').style.display = 'block';
    
    // Initialize temp storage with existing jadwal for this day
    tempJadwalData = {};
    jadwalsData.forEach(jadwal => {
        if (jadwal.hari === hari && jadwal.jam_mulai) {
            const waktuMulai = jadwal.jam_mulai.substring(0, 5);
            const key = hari + '_' + jadwal.kelas_id + '_' + waktuMulai;
            tempJadwalData[key] = {
                hari: jadwal.hari,
                jam_ke: '', // Will be set when needed
                kelas_id: jadwal.kelas_id,
                mapel_id: jadwal.mapel_id,
                guru_id: jadwal.guru_id,
                waktu_mulai: waktuMulai
            };
        }
    });
    
    // Attach event listeners to dropdowns
    document.querySelectorAll('.jadwal-select').forEach(select => {
        const value = select.value;
        const key = select.dataset.hari + '_' + select.dataset.kelasId + '_' + select.dataset.waktuMulai;
        
        // If dropdown has a value, ensure it's in temp storage
        if (value) {
            const [mapelId, guruId] = value.split('_');
            tempJadwalData[key] = {
                hari: select.dataset.hari,
                jam_ke: select.dataset.jamKe,
                kelas_id: select.dataset.kelasId,
                mapel_id: mapelId,
                guru_id: guruId,
                waktu_mulai: select.dataset.waktuMulai
            };
        }
        
        select.addEventListener('change', function() {
            const value = this.value;
            const key = this.dataset.hari + '_' + this.dataset.kelasId + '_' + this.dataset.waktuMulai;
            
            if (!value) {
                // Remove from temp storage
                delete tempJadwalData[key];
                return;
            }
            
            const [mapelId, guruId] = value.split('_');
            // Store in temp storage
            tempJadwalData[key] = {
                hari: this.dataset.hari,
                jam_ke: this.dataset.jamKe,
                kelas_id: this.dataset.kelasId,
                mapel_id: mapelId,
                guru_id: guruId,
                waktu_mulai: this.dataset.waktuMulai
            };
        });
    });
}

// Validate jadwal for conflicts
function validateJadwal(jadwalArray) {
    const errors = [];
    const conflicts = [];
    
    // Check for teacher conflicts (same teacher, different class, same time)
    for (let i = 0; i < jadwalArray.length; i++) {
        const j1 = jadwalArray[i];
        if (!j1.guru_id || !j1.mapel_id) continue;
        
        for (let j = i + 1; j < jadwalArray.length; j++) {
            const j2 = jadwalArray[j];
            if (!j2.guru_id || !j2.mapel_id) continue;
            
            // Check if same teacher, different class, same day, same time
            if (j1.guru_id == j2.guru_id && 
                j1.kelas_id != j2.kelas_id && 
                j1.hari === j2.hari && 
                j1.waktu_mulai === j2.waktu_mulai) {
                
                const guru = gurusData.find(g => g.id == j1.guru_id);
                const kelas1 = kelasData.find(k => k.id == j1.kelas_id);
                const kelas2 = kelasData.find(k => k.id == j2.kelas_id);
                
                conflicts.push({
                    guru: guru ? guru.nama : 'Unknown',
                    kelas1: kelas1 ? kelas1.nama_kelas : 'Unknown',
                    kelas2: kelas2 ? kelas2.nama_kelas : 'Unknown',
                    hari: j1.hari,
                    waktu: j1.waktu_mulai
                });
            }
        }
    }
    
    // Also check conflicts with existing jadwal in database
    jadwalArray.forEach(newJadwal => {
        if (!newJadwal.guru_id || !newJadwal.mapel_id) return;
        
        jadwalsData.forEach(existingJadwal => {
            // Skip if same class (it's an update)
            if (existingJadwal.kelas_id == newJadwal.kelas_id && 
                existingJadwal.hari === newJadwal.hari &&
                existingJadwal.jam_mulai && 
                existingJadwal.jam_mulai.substring(0, 5) === newJadwal.waktu_mulai) {
                return; // Skip, it's the same slot being updated
            }
            
            // Check if same teacher, different class, same day, same time
            if (existingJadwal.guru_id == newJadwal.guru_id &&
                existingJadwal.kelas_id != newJadwal.kelas_id &&
                existingJadwal.hari === newJadwal.hari &&
                existingJadwal.jam_mulai &&
                existingJadwal.jam_mulai.substring(0, 5) === newJadwal.waktu_mulai) {
                
                const guru = gurusData.find(g => g.id == newJadwal.guru_id);
                const kelas1 = kelasData.find(k => k.id == existingJadwal.kelas_id);
                const kelas2 = kelasData.find(k => k.id == newJadwal.kelas_id);
                
                // Check if conflict already added
                const alreadyAdded = conflicts.some(c => 
                    c.guru === (guru ? guru.nama : 'Unknown') &&
                    c.hari === newJadwal.hari &&
                    c.waktu === newJadwal.waktu_mulai
                );
                
                if (!alreadyAdded) {
                    conflicts.push({
                        guru: guru ? guru.nama : 'Unknown',
                        kelas1: kelas1 ? kelas1.nama_kelas : 'Unknown',
                        kelas2: kelas2 ? kelas2.nama_kelas : 'Unknown',
                        hari: newJadwal.hari,
                        waktu: newJadwal.waktu_mulai
                    });
                }
            }
        });
    });
    
    if (conflicts.length > 0) {
        let errorMsg = 'Ditemukan konflik jadwal:\n\n';
        conflicts.forEach((conflict, index) => {
            errorMsg += `${index + 1}. Guru ${conflict.guru} mengajar di kelas ${conflict.kelas1} dan ${conflict.kelas2} pada hari ${conflict.hari} pukul ${conflict.waktu}\n`;
        });
        errors.push(errorMsg);
    }
    
    return errors;
}

// Save all jadwal
function saveAllJadwal() {
    // Get current selected day
    const selectedHari = document.getElementById('select_hari_tabel').value;
    if (!selectedHari) {
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan',
            text: 'Pilih hari terlebih dahulu!',
            confirmButtonColor: '#B48EAD'
        });
        return;
    }
    
    // Convert temp storage to array (only for selected day)
    const jadwalArray = Object.values(tempJadwalData).filter(j => j.hari === selectedHari);
    
    if (jadwalArray.length === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: 'Tidak ada jadwal yang akan disimpan!',
            confirmButtonColor: '#B48EAD'
        });
        return;
    }
    
    // Validate
    const errors = validateJadwal(jadwalArray);
    if (errors.length > 0) {
        Swal.fire({
            icon: 'error',
            title: 'Konflik Jadwal',
            html: errors.join('<br><br>').replace(/\n/g, '<br>'),
            confirmButtonColor: '#dc3545',
            width: '600px'
        });
        return;
    }
    
    // Show loading
    const btn = document.getElementById('btn-save-jadwal');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Menyimpan...';
    
    // Send to server
    fetch('{{ route("jadwal.save-all") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            jadwal: jadwalArray
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Jadwal berhasil disimpan!',
                confirmButtonColor: '#B48EAD',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                // Clear temp storage
                tempJadwalData = {};
                // Reload page to show updated data
                window.location.reload();
            });
        } else {
            // Show error message
            const errorMsg = data.message || 'Terjadi kesalahan saat menyimpan jadwal';
            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: errorMsg.replace(/\n/g, '<br>'),
                confirmButtonColor: '#dc3545',
                width: '600px'
            });
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat menyimpan jadwal',
            confirmButtonColor: '#dc3545'
        });
        btn.disabled = false;
        btn.innerHTML = originalText;
    });
}

// Event listener for hari selection
document.getElementById('select_hari_tabel').addEventListener('change', function() {
    const hari = this.value;
    if (hari) {
        renderTimetable(hari);
    } else {
        document.getElementById('timetable-container').innerHTML = 
            '<p class="text-muted text-center">Pilih hari untuk menampilkan jadwal</p>';
        document.getElementById('save-jadwal-container').style.display = 'none';
    }
});

// Event listener for save button
document.getElementById('btn-save-jadwal').addEventListener('click', function() {
    saveAllJadwal();
});

// Make pagination arrows smaller
document.addEventListener('DOMContentLoaded', function() {
    function resizePaginationArrows() {
        const prevLink = document.querySelector('.jadwal-pagination .pagination .page-item:first-child .page-link');
        const nextLink = document.querySelector('.jadwal-pagination .pagination .page-item:last-child .page-link');
        
        if (prevLink) {
            prevLink.style.padding = '0.1rem 0.2rem';
            prevLink.style.fontSize = '0.3rem';
            prevLink.style.minWidth = '24px';
            prevLink.style.maxWidth = '24px';
            prevLink.style.width = '24px';
            prevLink.style.height = '24px';
            prevLink.style.display = 'flex';
            prevLink.style.alignItems = 'center';
            prevLink.style.justifyContent = 'center';
            prevLink.style.overflow = 'hidden';
            
            const prevSpan = prevLink.querySelector('span');
            if (prevSpan) {
                prevSpan.style.fontSize = '0.25rem';
                prevSpan.style.transform = 'scale(0.35)';
                prevSpan.style.lineHeight = '1';
                prevSpan.style.margin = '0';
                prevSpan.style.padding = '0';
            }
        }
        
        if (nextLink) {
            nextLink.style.padding = '0.1rem 0.2rem';
            nextLink.style.fontSize = '0.3rem';
            nextLink.style.minWidth = '24px';
            nextLink.style.maxWidth = '24px';
            nextLink.style.width = '24px';
            nextLink.style.height = '24px';
            nextLink.style.display = 'flex';
            nextLink.style.alignItems = 'center';
            nextLink.style.justifyContent = 'center';
            nextLink.style.overflow = 'hidden';
            
            const nextSpan = nextLink.querySelector('span');
            if (nextSpan) {
                nextSpan.style.fontSize = '0.25rem';
                nextSpan.style.transform = 'scale(0.35)';
                nextSpan.style.lineHeight = '1';
                nextSpan.style.margin = '0';
                nextSpan.style.padding = '0';
            }
        }
    }
    
    // Run immediately
    resizePaginationArrows();
    
    // Run after a short delay to catch dynamically loaded content
    setTimeout(resizePaginationArrows, 100);
    setTimeout(resizePaginationArrows, 500);
    
    // Use MutationObserver to watch for pagination changes
    const observer = new MutationObserver(function(mutations) {
        resizePaginationArrows();
    });
    
    const paginationContainer = document.querySelector('.jadwal-pagination');
    if (paginationContainer) {
        observer.observe(paginationContainer, {
            childList: true,
            subtree: true
        });
    }
});
</script>
@endpush
@endsection
