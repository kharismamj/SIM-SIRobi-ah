@extends('layouts.app')

@section('title', 'Edit Sarana & Prasarana - SIRobi\'ah')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold">Edit Sarana & Prasarana</h1>
</div>

<div class="card card-lilac">
    <div class="card-body">
        <form action="{{ route('sarpras.update', $sarpra->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="kode_inventaris" class="form-label">Kode Inventaris <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('kode_inventaris') is-invalid @enderror"
                    id="kode_inventaris" name="kode_inventaris" value="{{ old('kode_inventaris', $sarpra->kode_inventaris) }}"
                    placeholder="Masukkan kode inventaris" required>
                @error('kode_inventaris')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                    id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $sarpra->nama_barang) }}"
                    placeholder="Masukkan nama barang" required>
                @error('nama_barang')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                            id="jumlah" name="jumlah" value="{{ old('jumlah', $sarpra->jumlah) }}"
                            placeholder="Masukkan jumlah" min="1" required>
                        @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                        <select class="form-select @error('kondisi') is-invalid @enderror"
                            id="kondisi" name="kondisi" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baik" {{ old('kondisi', $sarpra->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak Ringan" {{ old('kondisi', $sarpra->kondisi) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="Rusak Berat" {{ old('kondisi', $sarpra->kondisi) == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                        @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('lokasi') is-invalid @enderror"
                    id="lokasi" name="lokasi" value="{{ old('lokasi', $sarpra->lokasi) }}"
                    placeholder="Masukkan lokasi barang" required>
                @error('lokasi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror"
                    id="keterangan" name="keterangan" rows="4"
                    placeholder="Masukkan keterangan (opsional)">{{ old('keterangan', $sarpra->keterangan) }}</textarea>
                @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-check-circle me-2"></i>Update
                </button>
                <a href="{{ route('sarpras.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection