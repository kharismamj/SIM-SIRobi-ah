@extends('layouts.app')

@section('title', 'Jurnal Mengajar - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-journal-text me-2"></i>Jurnal Mengajar
    </h2>
</div>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('jurnal-mengajar.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="guru_id" class="form-label">Guru</label>
                <select class="form-select" id="guru_id" name="guru_id">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
                <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" 
                       value="{{ request('nama_mapel') }}" placeholder="Cari mata pelajaran...">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('jurnal-mengajar.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

@if($mapels->count() > 0)
<div class="row">
    @foreach($mapels as $mapel)
    <div class="col-md-4 mb-4">
        <div class="card card-lilac h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-file-earmark-text" style="font-size: 4rem; color: var(--lilac-400);"></i>
                </div>
                <h5 class="card-title">{{ $mapel->nama_mapel }}</h5>
                <p class="text-muted small mb-3">
                    @if($mapel->kode_mapel)
                        Kode: {{ $mapel->kode_mapel }}
                    @endif
                    @if($mapel->tingkat)
                        | Tingkat: {{ $mapel->tingkat }}
                    @endif
                    @if($mapel->guru)
                        <br><strong>Guru:</strong> {{ $mapel->guru->nama }}
                    @endif
                </p>
                <a href="{{ route('jurnal-mengajar.mapel', $mapel->id) }}" class="btn btn-lilac">
                    <i class="bi bi-journal-text me-2"></i>Buka Jurnal
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card card-lilac">
    <div class="card-body text-center py-5">
        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
        <p class="text-muted mt-3">Tidak ada mata pelajaran ditemukan.</p>
    </div>
</div>
@endif
@endsection





