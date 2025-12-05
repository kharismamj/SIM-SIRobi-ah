@extends('layouts.app')

@section('title', 'Edit Absensi - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-pencil me-2"></i>Edit Absensi</h2>
    <a href="{{ route('absensi.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
</div>
<div class="card card-lilac">
    <div class="card-lilac-header"><h5 class="mb-0">Form Edit Absensi</h5></div>
    <div class="card-body">
        <form action="{{ route('absensi.update', $absensi) }}" method="POST">
            @csrf @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6"><label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                    <select class="form-select @error('siswa_id') is-invalid @enderror" id="siswa_id" name="siswa_id" required>
                        <option value="">Pilih Siswa</option>
                        @foreach($siswas as $s)<option value="{{ $s->id }}" {{ old('siswa_id', $absensi->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama }} - {{ $s->nisn }}</option>@endforeach
                    </select>
                    @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6"><label for="mapel_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('mapel_id') is-invalid @enderror" id="mapel_id" name="mapel_id" required>
                        <option value="">Pilih Mapel</option>
                        @foreach($mapels as $m)<option value="{{ $m->id }}" {{ old('mapel_id', $absensi->mapel_id) == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>@endforeach
                    </select>
                    @error('mapel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', $absensi->tanggal) }}" required>
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6"><label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="Hadir" {{ old('status', $absensi->status) == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="Izin" {{ old('status', $absensi->status) == 'Izin' ? 'selected' : '' }}>Izin</option>
                        <option value="Sakit" {{ old('status', $absensi->status) == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="Alpa" {{ old('status', $absensi->status) == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac"><i class="bi bi-save me-2"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection





