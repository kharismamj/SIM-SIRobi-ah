@extends('layouts.app')

@section('title', 'Edit Nilai - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Nilai
    </h2>
    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

@php
    $raports = \App\Models\Raport::where('siswa_id', $nilai->siswa_id)->get();
@endphp

@if($raports->count() > 0)
<div class="alert alert-info">
    <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Informasi Raport</h6>
    <p class="mb-2">Siswa ini memiliki raport yang terkait. Setelah mengubah nilai, jangan lupa untuk regenerate raport:</p>
    <div class="d-flex flex-wrap gap-2">
        @foreach($raports as $raport)
            <a href="{{ route('raport.edit', $raport) }}" class="btn btn-sm btn-warning text-white" target="_blank">
                <i class="bi bi-arrow-clockwise me-1"></i>Regenerate: {{ $raport->semester }} - {{ $raport->tahun_ajaran }}
            </a>
        @endforeach
    </div>
</div>
@endif

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Nilai</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('nilai.update', $nilai) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tugas_id" class="form-label">Tugas <span class="text-danger">*</span></label>
                    <select class="form-select @error('tugas_id') is-invalid @enderror" 
                            id="tugas_id" name="tugas_id" required>
                        <option value="">Pilih Tugas</option>
                        @foreach($tugas as $t)
                            <option value="{{ $t->id }}" {{ old('tugas_id', $nilai->tugas_id) == $t->id ? 'selected' : '' }}>
                                {{ $t->judul }} - {{ $t->mapel->nama_mapel ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('tugas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                    <select class="form-select @error('siswa_id') is-invalid @enderror" 
                            id="siswa_id" name="siswa_id" required>
                        <option value="">Pilih Siswa</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id', $nilai->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nisn }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nilai" class="form-label">Nilai <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('nilai') is-invalid @enderror" 
                           id="nilai" name="nilai" value="{{ old('nilai', $nilai->nilai) }}" min="0" max="100" step="0.01" required>
                    @error('nilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_dinilai" class="form-label">Tanggal Dinilai</label>
                    <input type="date" class="form-control @error('tanggal_dinilai') is-invalid @enderror" 
                           id="tanggal_dinilai" name="tanggal_dinilai" value="{{ old('tanggal_dinilai', $nilai->tanggal_dinilai) }}">
                    @error('tanggal_dinilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $nilai->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection




