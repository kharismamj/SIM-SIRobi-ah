@extends('layouts.app')

@section('title', 'Edit Pengumuman - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-megaphone me-2"></i>Edit Pengumuman
    </h2>
    <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Pengumuman</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pengumuman.update', $pengumuman) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Pengumuman <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                       id="judul" name="judul" value="{{ old('judul', $pengumuman->judul) }}" 
                       placeholder="Masukkan judul pengumuman" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Isi Pengumuman <span class="text-danger">*</span></label>
                <textarea class="form-control @error('isi') is-invalid @enderror" 
                          id="isi" name="isi" rows="10" 
                          placeholder="Masukkan isi pengumuman" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                @error('isi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Anda dapat menggunakan format teks biasa atau HTML untuk memformat isi pengumuman.</small>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update Pengumuman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

