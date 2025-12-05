@extends('layouts.app')

@section('title', 'Detail Alumni - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-mortarboard me-2"></i>Detail Alumni
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('alumni.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Informasi Alumni</h5>
    </div>
    <div class="card-body">
        @if($alumni->siswa)
        <table class="table table-borderless">
            <tr>
                <th width="200">NISN</th>
                <td>{{ $alumni->siswa->nisn }}</td>
            </tr>
            <tr>
                <th>NISM</th>
                <td>{{ $alumni->siswa->nism }}</td>
            </tr>
            <tr>
                <th>NISPP</th>
                <td>{{ $alumni->siswa->nispp ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIK</th>
                <td>{{ $alumni->siswa->nik ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $alumni->siswa->nama }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $alumni->siswa->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Tempat Lahir</th>
                <td>{{ $alumni->siswa->tempat_lahir ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td>{{ $alumni->siswa->tanggal_lahir ? \Carbon\Carbon::parse($alumni->siswa->tanggal_lahir)->format('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Diterima</th>
                <td>{{ $alumni->siswa->tanggal_diterima ? \Carbon\Carbon::parse($alumni->siswa->tanggal_diterima)->format('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <th>Kelas Terakhir</th>
                <td>{{ $alumni->kelasTerakhir ? $alumni->kelasTerakhir->nama_kelas : '-' }}</td>
            </tr>
            <tr>
                <th>Tahun Lulus</th>
                <td>{{ $alumni->tahun_lulus }}</td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>{{ $alumni->keterangan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $alumni->siswa->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. HP</th>
                <td>{{ $alumni->siswa->no_hp ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nama Ayah</th>
                <td>{{ $alumni->siswa->nama_ayah ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nama Ibu</th>
                <td>{{ $alumni->siswa->nama_ibu ?? '-' }}</td>
            </tr>
        </table>
        @else
        {{-- Debug info dan tampilkan informasi yang tersedia jika siswa tidak ditemukan --}}
        <table class="table table-borderless">
            <tr>
                <th width="200">Alumni ID</th>
                <td>{{ $alumni->id }}</td>
            </tr>
            <tr>
                <th>Siswa ID</th>
                <td>{{ $alumni->siswa_id ?? 'NULL' }}</td>
            </tr>
            <tr>
                <th>Tahun Lulus</th>
                <td>{{ $alumni->tahun_lulus }}</td>
            </tr>
            <tr>
                <th>Kelas Terakhir</th>
                <td>{{ $alumni->kelasTerakhir ? $alumni->kelasTerakhir->nama_kelas : '-' }}</td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>{{ $alumni->keterangan ?? '-' }}</td>
            </tr>
        </table>
        
        <div class="alert alert-danger mt-3">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Data siswa tidak ditemukan.</strong>
            @if($alumni->siswa_id)
                <br><small class="mt-2 d-block">
                    <strong>Alumni ID:</strong> {{ $alumni->id }}<br>
                    <strong>Siswa ID:</strong> {{ $alumni->siswa_id }}<br>
                    Data siswa dengan ID <strong>{{ $alumni->siswa_id }}</strong> tidak ditemukan di database siswa. 
                    Kemungkinan data siswa sudah dihapus atau ID tidak valid.
                </small>
            @else
                <br><small class="mt-2 d-block">
                    Data alumni ini tidak memiliki <strong>siswa_id</strong> yang valid. 
                    Data alumni harus memiliki referensi ke data siswa untuk menampilkan informasi lengkap.
                </small>
            @endif
            <br><small class="mt-2 d-block text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Untuk memperbaiki data ini, silakan hubungi administrator atau hapus dan buat ulang data alumni dengan memilih siswa yang valid.
            </small>
        </div>
        @endif
    </div>
</div>
@endsection

