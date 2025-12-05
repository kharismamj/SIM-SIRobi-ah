@extends('layouts.app')

@section('title', 'Edit Jurnal Mengajar - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Jurnal Mengajar
    </h2>
    <a href="{{ route('jurnal-mengajar.mapel', $jurnalMengajar->mapel_id) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Jurnal Mengajar</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Informasi:</strong><br>
            <strong>Guru:</strong> {{ $jurnalMengajar->guru->nama }}<br>
            <strong>Mata Pelajaran:</strong> {{ $jurnalMengajar->mapel->nama_mapel }}
        </div>

        <form action="{{ route('jurnal-mengajar.update', $jurnalMengajar) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" name="tanggal" 
                           value="{{ old('tanggal', $jurnalMengajar->tanggal->format('Y-m-d')) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="jam_ke" class="form-label">Jam Pelajaran Ke <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('jam_ke') is-invalid @enderror" 
                           id="jam_ke" name="jam_ke" 
                           value="{{ old('jam_ke', $jurnalMengajar->jam_ke) }}" min="1" required>
                    @error('jam_ke')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="uraian_materi" class="form-label">Uraian Materi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('uraian_materi') is-invalid @enderror" 
                          id="uraian_materi" name="uraian_materi" rows="5" required>{{ old('uraian_materi', $jurnalMengajar->uraian_materi) }}</textarea>
                @error('uraian_materi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $jurnalMengajar->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('jurnal-mengajar.mapel', $jurnalMengajar->mapel_id) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection











