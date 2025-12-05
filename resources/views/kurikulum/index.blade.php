@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
@endphp

@section('title', 'Kurikulum - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-folder2-open me-2"></i>Kurikulum
    </h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('kurikulum.create') }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah
        </a>
    @endif
</div>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('kurikulum.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="jenis" class="form-label">Jenis</label>
                <select class="form-select" id="jenis" name="jenis">
                    <option value="">Semua Jenis</option>
                    <option value="Jadwal" {{ request('jenis') == 'Jadwal' ? 'selected' : '' }}>Jadwal</option>
                    <option value="Kaldik" {{ request('jenis') == 'Kaldik' ? 'selected' : '' }}>Kaldik</option>
                    <option value="KOM" {{ request('jenis') == 'KOM' ? 'selected' : '' }}>KOM</option>
                    <option value="Supervisi" {{ request('jenis') == 'Supervisi' ? 'selected' : '' }}>Supervisi</option>
                    <option value="Informasi Kegiatan" {{ request('jenis') == 'Informasi Kegiatan' ? 'selected' : '' }}>Informasi Kegiatan</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="nama_berkas" class="form-label">Nama Berkas</label>
                <input type="text" class="form-control" id="nama_berkas" name="nama_berkas" value="{{ request('nama_berkas') }}" placeholder="Cari nama berkas...">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('kurikulum.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Nama Berkas</th>
                        <th>File</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kurikulums as $kurikulum)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge bg-info">{{ $kurikulum->jenis }}</span>
                            </td>
                            <td>{{ $kurikulum->nama_berkas }}</td>
                            <td>
                                @if($kurikulum->file)
                                    <a href="{{ route('kurikulum.download', $kurikulum->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-arrow-down me-1"></i>Download
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($kurikulum->keterangan, 50) ?? '-' }}</td>
                            <td>
                                <a href="{{ route('kurikulum.show', $kurikulum) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('kurikulum.edit', $kurikulum) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('kurikulum.destroy', $kurikulum) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
        </div>
    </div>
</div>
@endsection

