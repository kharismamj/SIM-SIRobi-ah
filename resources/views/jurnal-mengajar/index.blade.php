@extends('layouts.app')

@section('title', 'Jurnal Mengajar - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-journal-text me-2"></i>Jurnal Mengajar
    </h2>
</div>


<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">
            <i class="bi bi-person-badge me-2"></i>Guru: {{ $guru->nama }}
        </h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-0">Pilih mata pelajaran yang ingin Anda isi jurnal mengajarnya</p>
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
        <p class="text-muted mt-3">Anda belum memiliki mata pelajaran yang diampu.</p>
        <p class="text-muted">Silakan hubungi administrator untuk menambahkan mata pelajaran yang Anda ampu.</p>
    </div>
</div>
@endif
@endsection





