@extends('layouts.app')

@section('title', 'Detail Tugas - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-journal-text me-2"></i>Detail Tugas
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('tugas.edit', $tugas->id) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('tugas.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Tugas</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Judul</th>
                        <td><strong>{{ $tugas->judul }}</strong></td>
                    </tr>
                    <tr>
                        <th>Guru</th>
                        <td>{{ $tugas->guru->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $tugas->mapel->nama_mapel ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $tugas->kelas->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis</th>
                        <td>
                            <span class="badge bg-primary">{{ strtoupper($tugas->jenis) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $tugas->deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Diberikan</th>
                        <td>{{ $tugas->tanggal_diberikan ? \Carbon\Carbon::parse($tugas->tanggal_diberikan)->format('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tenggat</th>
                        <td>{{ $tugas->tenggat ? \Carbon\Carbon::parse($tugas->tenggat)->format('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $tugas->created_at ? $tugas->created_at->format('d F Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

