@extends('layouts.app')

@section('title', 'Edit Prestasi - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Prestasi
    </h2>
    <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Prestasi</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('prestasi.update', $prestasi) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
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
                    <input type="hidden" id="siswa_id" name="siswa_id" value="{{ old('siswa_id', $prestasi->siswa_id) }}">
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
                <div class="col-md-6">
                    <label for="jenis_prestasi" class="form-label">Jenis Prestasi <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_prestasi') is-invalid @enderror" 
                            id="jenis_prestasi" name="jenis_prestasi" required>
                        <option value="">Pilih Jenis Prestasi</option>
                        <option value="Akademik" {{ old('jenis_prestasi', $prestasi->jenis_prestasi) == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                        <option value="Non-Akademik" {{ old('jenis_prestasi', $prestasi->jenis_prestasi) == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
                        <option value="Olahraga" {{ old('jenis_prestasi', $prestasi->jenis_prestasi) == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                        <option value="Seni" {{ old('jenis_prestasi', $prestasi->jenis_prestasi) == 'Seni' ? 'selected' : '' }}>Seni</option>
                    </select>
                    @error('jenis_prestasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="nama_prestasi" class="form-label">Nama Prestasi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_prestasi') is-invalid @enderror" 
                           id="nama_prestasi" name="nama_prestasi" 
                           value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}" required>
                    @error('nama_prestasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                          id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $prestasi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                    <select class="form-select @error('tingkat') is-invalid @enderror" 
                            id="tingkat" name="tingkat" required>
                        <option value="">Pilih Tingkat</option>
                        <option value="Sekolah" {{ old('tingkat', $prestasi->tingkat) == 'Sekolah' ? 'selected' : '' }}>Sekolah</option>
                        <option value="Kecamatan" {{ old('tingkat', $prestasi->tingkat) == 'Kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                        <option value="Kabupaten" {{ old('tingkat', $prestasi->tingkat) == 'Kabupaten' ? 'selected' : '' }}>Kabupaten</option>
                        <option value="Provinsi" {{ old('tingkat', $prestasi->tingkat) == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                        <option value="Nasional" {{ old('tingkat', $prestasi->tingkat) == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                        <option value="Internasional" {{ old('tingkat', $prestasi->tingkat) == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                    </select>
                    @error('tingkat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="juara" class="form-label">Juara</label>
                    <input type="text" class="form-control @error('juara') is-invalid @enderror" 
                           id="juara" name="juara" 
                           value="{{ old('juara', $prestasi->juara) }}" placeholder="Contoh: Juara 1, Juara 2, Harapan 1">
                    @error('juara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('tahun') is-invalid @enderror" 
                           id="tahun" name="tahun" 
                           value="{{ old('tahun', $prestasi->tahun) }}" 
                           min="2000" max="2100" required>
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" name="tanggal" 
                           value="{{ old('tanggal', $prestasi->tanggal->format('Y-m-d')) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="penyelenggara" class="form-label">Penyelenggara</label>
                    <input type="text" class="form-control @error('penyelenggara') is-invalid @enderror" 
                           id="penyelenggara" name="penyelenggara" 
                           value="{{ old('penyelenggara', $prestasi->penyelenggara) }}">
                    @error('penyelenggara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                @if($prestasi->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $prestasi->foto) }}" alt="Foto Prestasi" class="img-thumbnail" style="max-width: 200px;">
                        <p class="text-muted small">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                       id="foto" name="foto" accept="image/*">
                <small class="form-text text-muted">Format: JPG, PNG, GIF (Max: 2MB). Kosongkan jika tidak ingin mengubah foto.</small>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac" onclick="return validateForm()">
                    <i class="bi bi-save me-2"></i>Update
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

// Load siswa yang sudah dipilih saat edit
@if($prestasi->siswa_id)
    document.addEventListener('DOMContentLoaded', function() {
        fetch(`{{ route('keuangan.api.siswa') }}?id={{ $prestasi->siswa_id }}`)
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
    return true;
}
</script>
@endpush
@endsection


