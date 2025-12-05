@extends('layouts.app')

@section('title', 'Detail Sarana & Prasarana - SIRobi\'ah')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold">Detail Sarana & Prasarana</h1>
</div>

<div class="card card-lilac">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Kode Inventaris</label>
                    <p class="text-muted">{{ $sarpra->kode_inventaris }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Barang</label>
                    <p class="text-muted">{{ $sarpra->nama_barang }}</p>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah</label>
                    <p class="text-muted">{{ $sarpra->jumlah }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label fw-bold">Kondisi</label>
                    <p>
                        @if ($sarpra->kondisi == 'Baik')
                        <span class="badge bg-success">{{ $sarpra->kondisi }}</span>
                        @elseif ($sarpra->kondisi == 'Rusak Ringan')
                        <span class="badge bg-warning">{{ $sarpra->kondisi }}</span>
                        @else
                        <span class="badge bg-danger">{{ $sarpra->kondisi }}</span>
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Lokasi</label>
                    <p class="text-muted">{{ $sarpra->lokasi }}</p>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Keterangan</label>
            <p class="text-muted">{{ $sarpra->keterangan ?? '-' }}</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('sarpras.edit', $sarpra->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
            <form action="{{ route('sarpras.destroy', $sarpra->id) }}" method="POST" style="display:inline;"
                onsubmit="return confirm('Yakin hapus data ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-2"></i>Hapus
                </button>
            </form>
            <a href="{{ route('sarpras.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>
@endsection