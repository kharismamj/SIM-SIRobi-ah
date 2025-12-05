@extends('layouts.app')

@section('title', 'Edit Kelas - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Kelas
    </h2>
    <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Kelas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('kelas.update', $kelas) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror" 
                           id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                    @error('nama_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                    <select class="form-select @error('tingkat') is-invalid @enderror" 
                            id="tingkat" name="tingkat" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="7" {{ old('tingkat', $kelas->tingkat) == '7' ? 'selected' : '' }}>Kelas 7</option>
                        <option value="8" {{ old('tingkat', $kelas->tingkat) == '8' ? 'selected' : '' }}>Kelas 8</option>
                        <option value="9" {{ old('tingkat', $kelas->tingkat) == '9' ? 'selected' : '' }}>Kelas 9</option>
                    </select>
                    @error('tingkat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                <select class="form-select @error('wali_kelas_id') is-invalid @enderror" 
                        id="wali_kelas_id" name="wali_kelas_id">
                    <option value="">Pilih Wali Kelas</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $guru->id ? 'selected' : '' }}>
                            {{ $guru->nama }}
                        </option>
                    @endforeach
                </select>
                @error('wali_kelas_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection





