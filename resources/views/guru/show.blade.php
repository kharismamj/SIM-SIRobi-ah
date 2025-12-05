@extends('layouts.app')

@section('title', 'Detail Guru - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-person-badge me-2"></i>Detail Guru
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('guru.edit', $guru) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('guru.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Guru</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">NIPY</th>
                        <td>{{ $guru->nipy }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $guru->nama }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $guru->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>
                            {{ $guru->tempat_lahir ?? '-' }}, 
                            {{ $guru->tanggal_lahir ? $guru->tanggal_lahir->format('d M Y') : '-' }}
                            @if($guru->umur)
                                <span class="badge bg-light text-dark ms-2">{{ $guru->umur }} tahun</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>TMT</th>
                        <td>{{ $guru->tmt ? $guru->tmt->format('d M Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>NIK</th>
                        <td>{{ $guru->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge 
                                @if($guru->status == 'Aktif') bg-success
                                @elseif($guru->status == 'Cuti') bg-warning
                                @elseif($guru->status == 'Mutasi') bg-info
                                @else bg-secondary
                                @endif">
                                {{ $guru->status }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>{{ $guru->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $guru->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $guru->created_at ? $guru->created_at->format('d F Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection





