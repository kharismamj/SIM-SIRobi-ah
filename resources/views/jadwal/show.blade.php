@extends('layouts.app')

@section('title', 'Detail Jadwal - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-calendar3 me-2"></i>Detail Jadwal</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('jadwal.edit', $jadwal) }}" class="btn btn-warning text-white"><i class="bi bi-pencil me-2"></i>Edit</a>
        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header"><h5 class="mb-0">Informasi Jadwal</h5></div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="200">Hari</th><td>{{ $jadwal->hari }}</td></tr>
                    <tr><th>Kelas</th><td>{{ $jadwal->kelas->nama_kelas }}</td></tr>
                    <tr><th>Mata Pelajaran</th><td>{{ $jadwal->mapel->nama_mapel }}</td></tr>
                    <tr><th>Guru</th><td>{{ $jadwal->guru->nama }}</td></tr>
                    <tr><th>Waktu</th><td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td></tr>
                    <tr><th>Tanggal Dibuat</th><td>{{ $jadwal->created_at ? $jadwal->created_at->format('d F Y H:i') : '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection





