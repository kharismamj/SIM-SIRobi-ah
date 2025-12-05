@extends('layouts.app')

@section('title', 'Edit Tugas - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Tugas
    </h2>
    <a href="{{ route('tugas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Tugas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('tugas.update', $tugas->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="guru_id" class="form-label">Guru <span class="text-danger">*</span></label>
                    <select class="form-select @error('guru_id') is-invalid @enderror" 
                            id="guru_id" name="guru_id" required>
                        <option value="">Pilih Guru</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ old('guru_id', $tugas->guru_id) == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('guru_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                    <select class="form-select @error('mapel_id') is-invalid @enderror" 
                            id="mapel_id" name="mapel_id">
                        <option value="">Pilih Mata Pelajaran</option>
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}" {{ old('mapel_id', $tugas->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('mapel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kelas_id" class="form-label">Kelas</label>
                    <select class="form-select @error('kelas_id') is-invalid @enderror" 
                            id="kelas_id" name="kelas_id">
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $tugas->kelas_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="jenis" class="form-label">Jenis <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis') is-invalid @enderror" 
                            id="jenis" name="jenis" required>
                        <option value="">Pilih Jenis</option>
                        <option value="tugas" {{ old('jenis', $tugas->jenis) == 'tugas' ? 'selected' : '' }}>Tugas</option>
                        <option value="ulangan" {{ old('jenis', $tugas->jenis) == 'ulangan' ? 'selected' : '' }}>Ulangan</option>
                        <option value="praktik" {{ old('jenis', $tugas->jenis) == 'praktik' ? 'selected' : '' }}>Praktik</option>
                        <option value="uts" {{ old('jenis', $tugas->jenis) == 'uts' ? 'selected' : '' }}>UTS</option>
                        <option value="uas" {{ old('jenis', $tugas->jenis) == 'uas' ? 'selected' : '' }}>UAS</option>
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                       id="judul" name="judul" value="{{ old('judul', $tugas->judul) }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal_diberikan" class="form-label">Tanggal Diberikan <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_diberikan') is-invalid @enderror" 
                           id="tanggal_diberikan" name="tanggal_diberikan" value="{{ old('tanggal_diberikan', $tugas->tanggal_diberikan) }}" required>
                    @error('tanggal_diberikan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tenggat" class="form-label">Tenggat <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tenggat') is-invalid @enderror" 
                           id="tenggat" name="tenggat" value="{{ old('tenggat', $tugas->tenggat) }}" required>
                    @error('tenggat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('tugas.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection




