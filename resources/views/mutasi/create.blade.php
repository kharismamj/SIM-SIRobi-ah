@extends('layouts.app')

@section('title', 'Tambah Mutasi Siswa - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-arrow-left-right me-2"></i>Tambah Mutasi Siswa
    </h2>
    <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Mutasi Siswa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('mutasi.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6" style="position: relative;">
                    <label for="nama_siswa" class="form-label">Cari Nama Siswa <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control @error('nama_siswa') is-invalid @enderror" 
                           id="nama_siswa" 
                           name="nama_siswa" 
                           placeholder="Ketik nama siswa atau NISN..."
                           autocomplete="off"
                           required>
                    <input type="hidden" id="siswa_id" name="siswa_id">
                    <div id="siswa-suggestions" class="list-group" style="position: absolute; z-index: 1000; max-height: 200px; overflow-y: auto; display: none; width: 100%; margin-top: 2px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"></div>
                    @error('siswa_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6" id="info-siswa" style="display: none;">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" id="kelas_siswa" readonly>
                </div>
            </div>
            <div class="row mb-3" id="info-siswa-row2" style="display: none;">
                <div class="col-md-6">
                    <label class="form-label">NISN</label>
                    <input type="text" class="form-control" id="nisn_siswa" readonly>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jenis_mutasi" class="form-label">Jenis Mutasi <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_mutasi') is-invalid @enderror" id="jenis_mutasi" name="jenis_mutasi" required>
                        <option value="">Pilih Jenis Mutasi</option>
                        <option value="Mutasi Keluar" {{ old('jenis_mutasi') == 'Mutasi Keluar' ? 'selected' : '' }}>Mutasi Keluar</option>
                        <option value="Mutasi Pindah" {{ old('jenis_mutasi') == 'Mutasi Pindah' ? 'selected' : '' }}>Mutasi Pindah</option>
                    </select>
                    @error('jenis_mutasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_mutasi" class="form-label">Tanggal Mutasi <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_mutasi') is-invalid @enderror" 
                           id="tanggal_mutasi" name="tanggal_mutasi" value="{{ old('tanggal_mutasi', date('Y-m-d')) }}" required>
                    @error('tanggal_mutasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="sekolah_tujuan" class="form-label">Sekolah Tujuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('sekolah_tujuan') is-invalid @enderror" 
                           id="sekolah_tujuan" name="sekolah_tujuan" 
                           value="{{ old('sekolah_tujuan') }}" 
                           placeholder="Masukkan nama sekolah tujuan"
                           required>
                    @error('sekolah_tujuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="alasan_pindah" class="form-label">Alasan Pindah <span class="text-danger">*</span></label>
                    <select class="form-select @error('alasan_pindah') is-invalid @enderror" id="alasan_pindah" name="alasan_pindah" required>
                        <option value="">Pilih Alasan Pindah</option>
                        <option value="Ikut pindah orang tua" {{ old('alasan_pindah') == 'Ikut pindah orang tua' ? 'selected' : '' }}>Ikut pindah orang tua</option>
                        <option value="Masalah ekonomi" {{ old('alasan_pindah') == 'Masalah ekonomi' ? 'selected' : '' }}>Masalah ekonomi</option>
                        <option value="Lainnya" {{ old('alasan_pindah') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('alasan_pindah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3" id="alasan-lainnya-row" style="display: none;">
                <div class="col-md-12">
                    <label for="keterangan_mutasi" class="form-label">Tulis Alasan Pindah <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('keterangan_mutasi') is-invalid @enderror" 
                              id="keterangan_mutasi" name="keterangan_mutasi" 
                              rows="3" 
                              placeholder="Tuliskan alasan pindah">{{ old('keterangan_mutasi') }}</textarea>
                    @error('keterangan_mutasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('mutasi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac" onclick="return validateForm()">
                    <i class="bi bi-save me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let searchTimeout;
const siswaInput = document.getElementById('nama_siswa');
const siswaIdInput = document.getElementById('siswa_id');
const suggestionsDiv = document.getElementById('siswa-suggestions');
const infoSiswa = document.getElementById('info-siswa');

// Auto-select siswa jika ada parameter di URL
@if(request('siswa'))
    document.addEventListener('DOMContentLoaded', function() {
        fetch(`{{ route('keuangan.api.siswa') }}?id={{ request('siswa') }}`)
            .then(response => response.json())
            .then(data => {
                if (data.length > 0) {
                    selectSiswa(data[0]);
                }
            });
    });
@endif

siswaInput.addEventListener('input', function() {
    const query = this.value.trim();
    
    if (query.length < 2) {
        suggestionsDiv.style.display = 'none';
        return;
    }

    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetch(`{{ route('keuangan.api.siswa') }}?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                suggestionsDiv.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(siswa => {
                        const item = document.createElement('a');
                        item.className = 'list-group-item list-group-item-action';
                        item.href = '#';
                        item.innerHTML = `<strong>${siswa.nama}</strong> - ${siswa.nisn} (${siswa.kelas})`;
                        item.addEventListener('click', function(e) {
                            e.preventDefault();
                            selectSiswa(siswa);
                        });
                        suggestionsDiv.appendChild(item);
                    });
                    suggestionsDiv.style.display = 'block';
                } else {
                    suggestionsDiv.style.display = 'none';
                }
            });
    }, 300);
});

function selectSiswa(siswa) {
    siswaInput.value = siswa.nama;
    siswaIdInput.value = siswa.id;
    document.getElementById('kelas_siswa').value = siswa.kelas;
    document.getElementById('nisn_siswa').value = siswa.nisn;
    suggestionsDiv.style.display = 'none';
    infoSiswa.style.display = 'block';
    document.getElementById('info-siswa-row2').style.display = 'block';
}

// Hide suggestions when clicking outside
document.addEventListener('click', function(e) {
    if (!siswaInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
        suggestionsDiv.style.display = 'none';
    }
});

function validateForm() {
    if (!siswaIdInput.value || siswaIdInput.value === '') {
        alert('Silakan pilih siswa terlebih dahulu.');
        siswaInput.focus();
        return false;
    }
    
    const alasanPindah = document.getElementById('alasan_pindah').value;
    if (alasanPindah === 'Lainnya') {
        const keterangan = document.getElementById('keterangan_mutasi').value.trim();
        if (!keterangan) {
            alert('Silakan tuliskan alasan pindah.');
            document.getElementById('keterangan_mutasi').focus();
            return false;
        }
    }
    
    return true;
}

// Toggle input alasan lainnya
document.getElementById('alasan_pindah').addEventListener('change', function() {
    const alasanLainnyaRow = document.getElementById('alasan-lainnya-row');
    const keteranganInput = document.getElementById('keterangan_mutasi');
    
    if (this.value === 'Lainnya') {
        alasanLainnyaRow.style.display = 'block';
        keteranganInput.required = true;
    } else {
        alasanLainnyaRow.style.display = 'none';
        keteranganInput.required = false;
        keteranganInput.value = '';
    }
});

// Set initial state
@if(old('alasan_pindah') == 'Lainnya')
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('alasan-lainnya-row').style.display = 'block';
        document.getElementById('keterangan_mutasi').required = true;
    });
@endif
</script>
@endpush
@endsection

