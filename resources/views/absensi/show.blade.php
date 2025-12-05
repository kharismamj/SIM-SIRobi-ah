@extends('layouts.app')

@section('title', 'Detail Absensi - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-clipboard-check me-2"></i>Detail Absensi</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('absensi.edit', $absensi) }}" class="btn btn-warning text-white"><i class="bi bi-pencil me-2"></i>Edit</a>
        <a href="{{ route('absensi.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header"><h5 class="mb-0">Informasi Absensi</h5></div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="200">Tanggal</th><td>{{ $absensi->tanggal ? \Carbon\Carbon::parse($absensi->tanggal)->format('d F Y') : '-' }}</td></tr>
                    <tr><th>Siswa</th><td>{{ $absensi->siswa->nama }} ({{ $absensi->siswa->nisn }})</td></tr>
                    <tr><th>Mata Pelajaran</th><td>{{ $absensi->mapel->nama_mapel }}</td></tr>
                    <tr><th>Status</th><td><span class="badge @if($absensi->status == 'Hadir') bg-success @elseif($absensi->status == 'Izin') bg-info @elseif($absensi->status == 'Sakit') bg-warning @else bg-danger @endif">{{ $absensi->status }}</span></td></tr>
                    <tr><th>Tanggal Dibuat</th><td>{{ $absensi->created_at ? $absensi->created_at->format('d F Y H:i') : '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection





