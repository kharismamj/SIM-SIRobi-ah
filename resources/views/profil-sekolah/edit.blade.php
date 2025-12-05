@extends('layouts.app')

@section('title', 'Edit Profil Sekolah - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Profil Sekolah
    </h2>
    <a href="{{ route('profil-sekolah.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Profil Sekolah</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('profil-sekolah.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="sejarah" class="form-label">Sejarah <span class="text-danger">*</span></label>
                <textarea class="form-control @error('sejarah') is-invalid @enderror" 
                          id="sejarah" name="sejarah" rows="10" required>{{ old('sejarah', $profil->sejarah ?? '') }}</textarea>
                @error('sejarah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Isi sejarah sekolah/madrasah</small>
            </div>

            <div class="mb-4">
                <label for="visi" class="form-label">Visi <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('visi') is-invalid @enderror" 
                       id="visi" name="visi" 
                       value="{{ old('visi', $profil->visi ?? '') }}" required>
                @error('visi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Masukkan visi sekolah/madrasah</small>
            </div>

            <div class="mb-4">
                <label for="misi" class="form-label">Misi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('misi') is-invalid @enderror" 
                          id="misi" name="misi" rows="8" required>{{ old('misi', $profil->misi ?? '') }}</textarea>
                @error('misi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Isi misi sekolah/madrasah (pisahkan dengan baris baru untuk setiap poin)</small>
            </div>

            <div class="mb-4">
                <label for="struktur_organisasi" class="form-label">Struktur Organisasi</label>
                @if($profil && $profil->struktur_organisasi)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $profil->struktur_organisasi) }}" 
                             alt="Struktur Organisasi Saat Ini" 
                             class="img-thumbnail" 
                             style="max-width: 500px; max-height: 500px;">
                        <p class="text-muted small mt-2">Struktur organisasi saat ini</p>
                    </div>
                @endif
                <input type="file" class="form-control @error('struktur_organisasi') is-invalid @enderror" 
                       id="struktur_organisasi" name="struktur_organisasi" accept="image/*">
                @error('struktur_organisasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format: JPG, PNG, GIF (Max: 5MB). Kosongkan jika tidak ingin mengubah gambar.</small>
            </div>

            <div class="mb-4">
                <label for="gambar_biaya" class="form-label">Gambar Biaya Pendaftaran</label>
                @if($profil && $profil->gambar_biaya)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $profil->gambar_biaya) }}" 
                             alt="Gambar Biaya Saat Ini" 
                             class="img-thumbnail" 
                             style="max-width: 500px; max-height: 500px;">
                        <p class="text-muted small mt-2">Gambar biaya saat ini</p>
                    </div>
                @endif
                <input type="file" class="form-control @error('gambar_biaya') is-invalid @enderror" 
                       id="gambar_biaya" name="gambar_biaya" accept="image/*">
                @error('gambar_biaya')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format: JPG, PNG, GIF (Max: 5MB). Gambar ini akan ditampilkan di halaman pendaftaran online. Kosongkan jika tidak ingin mengubah gambar.</small>
            </div>

            <div class="mb-4">
                <label for="gambar_biaya_daftar_ulang" class="form-label">Gambar Biaya Daftar Ulang</label>
                @if($profil && $profil->gambar_biaya_daftar_ulang)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $profil->gambar_biaya_daftar_ulang) }}" 
                             alt="Gambar Biaya Daftar Ulang Saat Ini" 
                             class="img-thumbnail" 
                             style="max-width: 500px; max-height: 500px;">
                        <p class="text-muted small mt-2">Gambar biaya daftar ulang saat ini</p>
                    </div>
                @endif
                <input type="file" class="form-control @error('gambar_biaya_daftar_ulang') is-invalid @enderror" 
                       id="gambar_biaya_daftar_ulang" name="gambar_biaya_daftar_ulang" accept="image/*">
                @error('gambar_biaya_daftar_ulang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format: JPG, PNG, GIF (Max: 5MB). Gambar ini akan ditampilkan di halaman profil sekolah. Kosongkan jika tidak ingin mengubah gambar.</small>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('profil-sekolah.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

