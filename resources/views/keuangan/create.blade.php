@extends('layouts.app')

@section('title', 'Tambah Keuangan - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-cash-coin me-2"></i>Tambah Keuangan
    </h2>
    <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-4" id="keuanganTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pemasukan-tab" data-bs-toggle="tab" data-bs-target="#pemasukan" type="button" role="tab" aria-controls="pemasukan" aria-selected="true">
            <i class="bi bi-arrow-down-circle me-2"></i>Pemasukan
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="pengeluaran-tab" data-bs-toggle="tab" data-bs-target="#pengeluaran" type="button" role="tab" aria-controls="pengeluaran" aria-selected="false">
            <i class="bi bi-arrow-up-circle me-2"></i>Pengeluaran
        </button>
    </li>
</ul>

<div class="tab-content" id="keuanganTabsContent">
    <!-- Tab Pemasukan -->
    <div class="tab-pane fade show active" id="pemasukan" role="tabpanel" aria-labelledby="pemasukan-tab">
        <div class="card card-lilac">
            <div class="card-lilac-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-arrow-down-circle me-2"></i>Form Pemasukan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('keuangan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tipe" value="Pemasukan">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="kategori_pemasukan" class="form-label">Kategori</label>
                            <input type="text" class="form-control @error('kategori') is-invalid @enderror" 
                                   id="kategori_pemasukan" name="kategori" value="{{ old('kategori') }}" 
                                   placeholder="Contoh: Pembayaran SPP, Iuran, dll">
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="jenis_pemasukan" class="form-label">Jenis</label>
                            <select class="form-select @error('jenis') is-invalid @enderror" 
                                    id="jenis_pemasukan" name="jenis">
                                <option value="">Pilih Jenis (Opsional)</option>
                                <option value="Syahriyyah" {{ old('jenis') == 'Syahriyyah' ? 'selected' : '' }}>Syahriyyah</option>
                                <option value="Daftar Ulang" {{ old('jenis') == 'Daftar Ulang' ? 'selected' : '' }}>Daftar Ulang</option>
                                <option value="Iuran" {{ old('jenis') == 'Iuran' ? 'selected' : '' }}>Iuran</option>
                                <option value="Uang Jajan" {{ old('jenis') == 'Uang Jajan' ? 'selected' : '' }}>Uang Jajan</option>
                                <option value="BOS" {{ old('jenis') == 'BOS' ? 'selected' : '' }}>BOS</option>
                                <option value="Lainnya" {{ old('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="siswa_id_pemasukan" class="form-label">Siswa</label>
                            <select class="form-select @error('siswa_id') is-invalid @enderror" 
                                    id="siswa_id_pemasukan" name="siswa_id">
                                <option value="">Pilih Siswa (Opsional)</option>
                                @foreach($siswas as $siswa)
                                    <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                        {{ $siswa->nama }} ({{ $siswa->nisn }})
                                    </option>
                                @endforeach
                            </select>
                            @error('siswa_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status_pemasukan" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status_pemasukan" name="status">
                                <option value="">Pilih Status (Opsional)</option>
                                <option value="Lunas" {{ old('status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="Belum Lunas" {{ old('status') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                <option value="Cicilan" {{ old('status') == 'Cicilan' ? 'selected' : '' }}>Cicilan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="jumlah_pemasukan" class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                   id="jumlah_pemasukan" name="jumlah" value="{{ old('jumlah') }}" min="0" step="0.01" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_pemasukan" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                                   id="tanggal_pemasukan" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan_pemasukan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan_pemasukan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-2"></i>Simpan Pemasukan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tab Pengeluaran -->
    <div class="tab-pane fade" id="pengeluaran" role="tabpanel" aria-labelledby="pengeluaran-tab">
        <div class="card card-lilac">
            <div class="card-lilac-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-arrow-up-circle me-2"></i>Form Pengeluaran</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('keuangan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tipe" value="Pengeluaran">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="kategori_pengeluaran" class="form-label">Kategori</label>
                            <input type="text" class="form-control @error('kategori') is-invalid @enderror" 
                                   id="kategori_pengeluaran" name="kategori" value="{{ old('kategori') }}" 
                                   placeholder="Contoh: Belanja Alat, Gaji Guru, Listrik, dll">
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="jenis_pengeluaran" class="form-label">Jenis</label>
                            <select class="form-select @error('jenis') is-invalid @enderror" 
                                    id="jenis_pengeluaran" name="jenis">
                                <option value="">Pilih Jenis (Opsional)</option>
                                <option value="Operasional" {{ old('jenis') == 'Operasional' ? 'selected' : '' }}>Operasional</option>
                                <option value="Gaji" {{ old('jenis') == 'Gaji' ? 'selected' : '' }}>Gaji</option>
                                <option value="Pemeliharaan" {{ old('jenis') == 'Pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
                                <option value="Lainnya" {{ old('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="jumlah_pengeluaran" class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                   id="jumlah_pengeluaran" name="jumlah" value="{{ old('jumlah') }}" min="0" step="0.01" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_pengeluaran" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                                   id="tanggal_pengeluaran" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan_pengeluaran" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan_pengeluaran" name="keterangan" rows="3" 
                                  placeholder="Detail pengeluaran...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-save me-2"></i>Simpan Pengeluaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

