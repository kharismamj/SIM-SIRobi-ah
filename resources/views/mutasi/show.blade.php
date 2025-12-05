@extends('layouts.app')

@section('title', 'Detail Mutasi Siswa - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-arrow-left-right me-2"></i>Detail Mutasi Siswa
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('mutasi.cetak-surat', $mutasi->id) }}" class="btn btn-success text-white" target="_blank">
            <i class="bi bi-printer me-2"></i>Cetak Surat Keterangan
        </a>
        <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Informasi Mutasi</h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="200">NISN</th>
                <td>{{ $mutasi->siswa->nisn }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $mutasi->siswa->nama }}</td>
            </tr>
            <tr>
                <th>Kelas Terakhir</th>
                <td>{{ $mutasi->kelasTerakhir->nama_kelas ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jenis Mutasi</th>
                <td>
                    <span class="badge bg-{{ $mutasi->jenis_mutasi == 'Mutasi Keluar' ? 'danger' : 'warning' }}">
                        {{ $mutasi->jenis_mutasi }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Sekolah Tujuan</th>
                <td>{{ $mutasi->sekolah_tujuan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alasan Pindah</th>
                <td>{{ $mutasi->alasan_pindah ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Mutasi</th>
                <td>{{ $mutasi->tanggal_mutasi ? \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d F Y') : '-' }}</td>
            </tr>
            @if($mutasi->keterangan_mutasi)
            <tr>
                <th>Keterangan Tambahan</th>
                <td>{{ $mutasi->keterangan_mutasi }}</td>
            </tr>
            @endif
            @if($mutasi->createdBy)
            <tr>
                <th>Dibuat Oleh</th>
                <td>{{ $mutasi->createdBy->name }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>
@endsection

