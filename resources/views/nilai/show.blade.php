@extends('layouts.app')

@section('title', 'Detail Nilai - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-star me-2"></i>Detail Nilai
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('nilai.edit', $nilai) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Nilai</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Siswa</th>
                        <td><strong>{{ $nilai->siswa->nama ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <th>Tugas</th>
                        <td>{{ $nilai->tugas->judul ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nilai</th>
                        <td>
                            <span class="badge {{ $nilai->nilai >= 80 ? 'bg-success' : ($nilai->nilai >= 60 ? 'bg-warning' : 'bg-danger') }}" style="font-size: 1.2rem;">
                                {{ $nilai->nilai }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Dinilai</th>
                        <td>{{ $nilai->tanggal_dinilai ? \Carbon\Carbon::parse($nilai->tanggal_dinilai)->format('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $nilai->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $nilai->created_at ? $nilai->created_at->format('d F Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

