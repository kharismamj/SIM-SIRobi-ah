@extends('layouts.app')

@section('title', 'Edit Mapel - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-pencil me-2"></i>Edit Mata Pelajaran</h2>
    <a href="{{ route('mapel.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
</div>
<div class="card card-lilac">
    <div class="card-lilac-header"><h5 class="mb-0">Form Edit Mata Pelajaran</h5></div>
    <div class="card-body">
        <form action="{{ route('mapel.update', $mapel) }}" method="POST">
            @csrf @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kode_mapel" class="form-label">Kode Mapel <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_mapel') is-invalid @enderror" id="kode_mapel" name="kode_mapel" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" required>
                    @error('kode_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="nama_mapel" class="form-label">Nama Mapel <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_mapel') is-invalid @enderror" id="nama_mapel" name="nama_mapel" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                    @error('nama_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="guru_id" class="form-label">Guru Pengampu</label>
                <select class="form-select @error('guru_id') is-invalid @enderror" id="guru_id" name="guru_id">
                    <option value="">Pilih Guru</option>
                    @foreach($gurus as $guru)<option value="{{ $guru->id }}" {{ old('guru_id', $mapel->guru_id) == $guru->id ? 'selected' : '' }}>{{ $guru->nama }}</option>@endforeach
                </select>
                @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('mapel.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac"><i class="bi bi-save me-2"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection





