@extends('layouts.app')

@section('title', 'Edit Keuangan - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Keuangan
    </h2>
    <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Keuangan</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('keuangan.update', $keuangan) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tipe" class="form-label">Tipe <span class="text-danger">*</span></label>
                    <select class="form-select @error('tipe') is-invalid @enderror" 
                            id="tipe" name="tipe" required onchange="toggleSiswaField()">
                        <option value="">Pilih Tipe</option>
                        <option value="Pemasukan" {{ old('tipe', $keuangan->tipe) == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="Pengeluaran" {{ old('tipe', $keuangan->tipe) == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                    @error('tipe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" class="form-control @error('kategori') is-invalid @enderror" 
                           id="kategori" name="kategori" value="{{ old('kategori', $keuangan->kategori) }}" 
                           placeholder="Contoh: Pembayaran SPP, Belanja Alat, dll">
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jenis" class="form-label">Jenis</label>
                    <select class="form-select @error('jenis') is-invalid @enderror" 
                            id="jenis" name="jenis">
                        <option value="">Pilih Jenis (Opsional)</option>
                        <option value="Syahriyyah" {{ old('jenis', $keuangan->jenis) == 'Syahriyyah' ? 'selected' : '' }}>Syahriyyah</option>
                        <option value="Daftar Ulang" {{ old('jenis', $keuangan->jenis) == 'Daftar Ulang' ? 'selected' : '' }}>Daftar Ulang</option>
                        <option value="Iuran" {{ old('jenis', $keuangan->jenis) == 'Iuran' ? 'selected' : '' }}>Iuran</option>
                        <option value="Uang Jajan" {{ old('jenis', $keuangan->jenis) == 'Uang Jajan' ? 'selected' : '' }}>Uang Jajan</option>
                        <option value="BOS" {{ old('jenis', $keuangan->jenis) == 'BOS' ? 'selected' : '' }}>BOS</option>
                        <option value="Lainnya" {{ old('jenis', $keuangan->jenis) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6" id="siswa-field">
                    <label for="siswa_id" class="form-label">Siswa</label>
                    <select class="form-select @error('siswa_id') is-invalid @enderror" 
                            id="siswa_id" name="siswa_id">
                        <option value="">Pilih Siswa (Opsional)</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id', $keuangan->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nisn }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                           id="jumlah" name="jumlah" value="{{ old('jumlah', $keuangan->jumlah) }}" min="0" step="0.01" required>
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" name="tanggal" value="{{ old('tanggal', $keuangan->tanggal) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" name="status">
                        <option value="">Pilih Status (Opsional)</option>
                        <option value="Lunas" {{ old('status', $keuangan->status) == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ old('status', $keuangan->status) == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="Cicilan" {{ old('status', $keuangan->status) == 'Cicilan' ? 'selected' : '' }}>Cicilan</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $keuangan->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleSiswaField() {
        const tipe = document.getElementById('tipe').value;
        const siswaField = document.getElementById('siswa-field');
        
        if (tipe === 'Pengeluaran') {
            siswaField.style.display = 'none';
            document.getElementById('siswa_id').value = '';
        } else {
            siswaField.style.display = 'block';
        }
    }
    
    // Check on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleSiswaField();
    });
</script>
@endpush
@endsection

