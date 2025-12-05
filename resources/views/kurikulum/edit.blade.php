@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Edit Kurikulum - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Kurikulum
    </h2>
    <a href="{{ route('kurikulum.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Kurikulum</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kurikulum.update', $kurikulum) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jenis" class="form-label">Jenis <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis') is-invalid @enderror" 
                            id="jenis" name="jenis" required>
                        <option value="">Pilih Jenis</option>
                        <option value="Jadwal" {{ old('jenis', $kurikulum->jenis) == 'Jadwal' ? 'selected' : '' }}>Jadwal</option>
                        <option value="Kaldik" {{ old('jenis', $kurikulum->jenis) == 'Kaldik' ? 'selected' : '' }}>Kaldik</option>
                        <option value="KOM" {{ old('jenis', $kurikulum->jenis) == 'KOM' ? 'selected' : '' }}>KOM</option>
                        <option value="Supervisi" {{ old('jenis', $kurikulum->jenis) == 'Supervisi' ? 'selected' : '' }}>Supervisi</option>
                        <option value="Informasi Kegiatan" {{ old('jenis', $kurikulum->jenis) == 'Informasi Kegiatan' ? 'selected' : '' }}>Informasi Kegiatan</option>
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="nama_berkas" class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_berkas') is-invalid @enderror" 
                           id="nama_berkas" name="nama_berkas" value="{{ old('nama_berkas', $kurikulum->nama_berkas) }}" required>
                    @error('nama_berkas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="file" class="form-label">File</label>
                @if($kurikulum->file)
                    <div class="mb-2">
                        <a href="{{ route('kurikulum.download', $kurikulum->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-file-earmark-arrow-down me-1"></i>Download File Saat Ini
                        </a>
                    </div>
                @endif
                <input type="file" class="form-control @error('file') is-invalid @enderror" 
                       id="file" name="file" accept=".pdf,.doc,.docx">
                <small class="text-muted">Format: PDF, DOC, DOCX (Max: 10MB). Kosongkan jika tidak ingin mengubah file.</small>
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $kurikulum->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('kurikulum.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

