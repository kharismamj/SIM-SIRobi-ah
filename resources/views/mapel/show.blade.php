@extends('layouts.app')

@section('title', 'Detail Mapel - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-book me-2"></i>Detail Mata Pelajaran</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('mapel.edit', $mapel) }}" class="btn btn-warning text-white"><i class="bi bi-pencil me-2"></i>Edit</a>
        <a href="{{ route('mapel.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header"><h5 class="mb-0">Informasi Mata Pelajaran</h5></div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th width="200">Kode Mapel</th><td>{{ $mapel->kode_mapel }}</td></tr>
                    <tr><th>Nama Mapel</th><td>{{ $mapel->nama_mapel }}</td></tr>
                    <tr><th>Guru Pengampu</th><td>{{ $mapel->guru->nama ?? '-' }}</td></tr>
                    <tr><th>Tanggal Dibuat</th><td>{{ $mapel->created_at ? $mapel->created_at->format('d F Y H:i') : '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection





