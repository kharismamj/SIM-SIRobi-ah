@extends('layouts.app')

@section('title', 'Tambah Raport - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-file-earmark-text me-2"></i>Tambah Raport
    </h2>
    <a href="{{ route('raport.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Tambah Raport</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('raport.store') }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                    <select class="form-select @error('siswa_id') is-invalid @enderror" 
                            id="siswa_id" name="siswa_id" required onchange="updateKelas()">
                        <option value="">Pilih Siswa</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" 
                                    data-kelas="{{ $siswa->kelas_id }}"
                                    {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nisn }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                    <select class="form-select @error('kelas_id') is-invalid @enderror" 
                            id="kelas_id" name="kelas_id" required>
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                    <select class="form-select @error('semester') is-invalid @enderror" 
                            id="semester" name="semester" required>
                        <option value="">Pilih Semester</option>
                        <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('tahun_ajaran') is-invalid @enderror" 
                           id="tahun_ajaran" name="tahun_ajaran" 
                           value="{{ old('tahun_ajaran', date('Y') . '/' . (date('Y') + 1)) }}" 
                           placeholder="2024/2025" required>
                    @error('tahun_ajaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="tanggal_raport" class="form-label">Tanggal Raport <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_raport') is-invalid @enderror" 
                           id="tanggal_raport" name="tanggal_raport" 
                           value="{{ old('tanggal_raport') }}" required>
                    @error('tanggal_raport')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="catatan_wali_kelas" class="form-label">Catatan Wali Kelas</label>
                <textarea class="form-control @error('catatan_wali_kelas') is-invalid @enderror" 
                          id="catatan_wali_kelas" name="catatan_wali_kelas" rows="3">{{ old('catatan_wali_kelas') }}</textarea>
                @error('catatan_wali_kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="saran" class="form-label">Saran</label>
                <textarea class="form-control @error('saran') is-invalid @enderror" 
                          id="saran" name="saran" rows="3">{{ old('saran') }}</textarea>
                @error('saran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Catatan:</strong> Nilai akan dihitung otomatis dari data tugas dan nilai yang sudah ada. 
                Pastikan siswa sudah memiliki tugas dan nilai yang lengkap.
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('raport.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Buat Raport
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateKelas() {
        const siswaSelect = document.getElementById('siswa_id');
        const kelasSelect = document.getElementById('kelas_id');
        const selectedOption = siswaSelect.options[siswaSelect.selectedIndex];
        
        if (selectedOption.value && selectedOption.dataset.kelas) {
            kelasSelect.value = selectedOption.dataset.kelas;
        }
    }
</script>
@endpush
@endsection




