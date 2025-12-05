@extends('layouts.app')

@section('title', 'Konfigurasi Pembayaran - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-gear me-2"></i>Konfigurasi Pembayaran
    </h2>
    <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Keuangan
    </a>
</div>


<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Atur Nominal Pembayaran per Kelas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('konfigurasi-pembayaran.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-4">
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
                <div class="col-md-4">
                    <label for="jenis_pembayaran" class="form-label">Jenis Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_pembayaran') is-invalid @enderror" 
                            id="jenis_pembayaran" name="jenis_pembayaran" required>
                        <option value="">Pilih Jenis</option>
                        @foreach($jenisPembayaran as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_pembayaran') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_pembayaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="nominal" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('nominal') is-invalid @enderror" 
                           id="nominal" name="nominal" value="{{ old('nominal') }}" min="0" step="0.01" required>
                    @error('nominal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3" id="tahun-field" style="display: none;">
                <div class="col-md-4">
                    <label for="tahun" class="form-label">Tahun Ajaran</label>
                    <select class="form-select @error('tahun') is-invalid @enderror" 
                            id="tahun" name="tahun">
                        <option value="">Pilih Tahun (Opsional)</option>
                        @for($i = date('Y') - 2; $i <= date('Y') + 2; $i++)
                            <option value="{{ $i }}" {{ old('tahun') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                    <small class="text-muted">Hanya untuk Daftar Ulang (per tahun)</small>
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                          id="keterangan" name="keterangan" rows="2">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card card-lilac mt-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">Daftar Konfigurasi Pembayaran</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Jenis Pembayaran</th>
                        <th>Nominal</th>
                        <th>Tahun</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konfigurasi as $kelasId => $configs)
                        @foreach($configs as $config)
                            <tr>
                                <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                                <td>{{ $config->kelas->nama_kelas }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $config->jenis_pembayaran }}</span>
                                </td>
                                <td>
                                    <strong>Rp {{ number_format($config->nominal, 0, ',', '.') }}</strong>
                                </td>
                                <td>{{ $config->tahun ?? '-' }}</td>
                                <td>{{ $config->keterangan ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('konfigurasi-pembayaran.destroy', $config) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus konfigurasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada konfigurasi pembayaran</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('jenis_pembayaran').addEventListener('change', function() {
    const tahunField = document.getElementById('tahun-field');
    if (this.value === 'Daftar Ulang') {
        tahunField.style.display = 'flex';
        document.getElementById('tahun').required = false;
    } else {
        tahunField.style.display = 'none';
        document.getElementById('tahun').value = '';
    }
});

// Check on page load
document.addEventListener('DOMContentLoaded', function() {
    const jenisPembayaran = document.getElementById('jenis_pembayaran');
    if (jenisPembayaran && jenisPembayaran.value === 'Daftar Ulang') {
        document.getElementById('tahun-field').style.display = 'flex';
    }
});
</script>
@endpush
@endsection

