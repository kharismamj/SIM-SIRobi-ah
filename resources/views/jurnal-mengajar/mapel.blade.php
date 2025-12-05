@extends('layouts.app')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Jurnal Mengajar - ' . $mapel->nama_mapel . ' - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 style="color: var(--lilac-400);">
            <i class="bi bi-journal-text me-2"></i>Jurnal Mengajar
        </h2>
        <p class="text-muted mb-0">
            <strong>Mata Pelajaran:</strong> {{ $mapel->nama_mapel }}
            @if($guru)
                | <strong>Guru:</strong> {{ $guru->nama }}
            @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('jurnal-mengajar.create', $mapel->id) }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah Jurnal
        </a>
        <a href="{{ route('jurnal-mengajar.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>


@if($isAdmin)
<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('jurnal-mengajar.mapel', $mapel->id) }}" class="row g-3">
            <div class="col-md-3">
                <label for="guru_id" class="form-label">Guru</label>
                <select class="form-select" id="guru_id" name="guru_id">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="tanggal_dari" class="form-label">Tanggal Dari</label>
                <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-3">
                <label for="tanggal_sampai" class="form-label">Tanggal Sampai</label>
                <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('jurnal-mengajar.mapel', $mapel->id) }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        @if($isAdmin)
                        <th>Guru</th>
                        @endif
                        <th>Tanggal</th>
                        <th>Jam Ke</th>
                        <th>Uraian Materi</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurnals as $jurnal)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            @if($isAdmin)
                            <td>{{ $jurnal->guru->nama ?? '-' }}</td>
                            @endif
                            <td>{{ \Carbon\Carbon::parse($jurnal->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $jurnal->jam_ke }}</td>
                            <td>{{ Str::limit($jurnal->uraian_materi, 50) }}</td>
                            <td>{{ $jurnal->keterangan ? Str::limit($jurnal->keterangan, 30) : '-' }}</td>
                            <td>
                                <a href="{{ route('jurnal-mengajar.show', $jurnal) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('jurnal-mengajar.edit', $jurnal) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('jurnal-mengajar.destroy', $jurnal) }}" method="POST" class="d-inline delete-form" data-confirm-message="Yakin ingin menghapus jurnal ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? '7' : '6' }}" class="text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem; color: #ccc;"></i>
                                <p class="text-muted mt-2">Belum ada jurnal mengajar untuk mata pelajaran ini.</p>
                                <a href="{{ route('jurnal-mengajar.create', $mapel->id) }}" class="btn btn-lilac btn-sm mt-2">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah Jurnal Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

