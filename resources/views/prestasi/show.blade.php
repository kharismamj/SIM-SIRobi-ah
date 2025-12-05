@extends('layouts.app')

@section('title', 'Detail Prestasi - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-trophy me-2"></i>Detail Prestasi
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('prestasi.edit', $prestasi) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Prestasi</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Siswa</th>
                        <td>{{ $prestasi->siswa->nama }} ({{ $prestasi->siswa->nisn }})</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $prestasi->siswa->kelas ? $prestasi->siswa->kelas->nama_kelas : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nama Prestasi</th>
                        <td><strong>{{ $prestasi->nama_prestasi }}</strong></td>
                    </tr>
                    <tr>
                        <th>Jenis Prestasi</th>
                        <td><span class="badge bg-info">{{ $prestasi->jenis_prestasi }}</span></td>
                    </tr>
                    <tr>
                        <th>Tingkat</th>
                        <td><span class="badge bg-success">{{ $prestasi->tingkat }}</span></td>
                    </tr>
                    <tr>
                        <th>Juara</th>
                        <td><span class="badge bg-warning">{{ $prestasi->juara ?? '-' }}</span></td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ \Carbon\Carbon::parse($prestasi->tanggal)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tahun</th>
                        <td>{{ $prestasi->tahun }}</td>
                    </tr>
                    <tr>
                        <th>Penyelenggara</th>
                        <td>{{ $prestasi->penyelenggara ?? '-' }}</td>
                    </tr>
                    @if($prestasi->deskripsi)
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $prestasi->deskripsi }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        @if($prestasi->foto)
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Foto Prestasi</h5>
            </div>
            <div class="card-body text-center">
                <img src="{{ asset('storage/' . $prestasi->foto) }}" alt="Foto Prestasi" class="img-fluid rounded">
            </div>
        </div>
        @endif
    </div>
</div>
@endsection











