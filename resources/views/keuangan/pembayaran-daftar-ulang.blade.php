@extends('layouts.app')

@section('title', 'Pembayaran Daftar Ulang - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-file-earmark-text me-2"></i>Pembayaran Daftar Ulang
    </h2>
    <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>


<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Pembayaran Daftar Ulang</h5>
    </div>
    <div class="card-body">
        <form id="formPembayaran" action="{{ route('keuangan.pembayaran-khusus.store') }}" method="POST">
            @csrf
            <input type="hidden" name="jenis" value="Daftar Ulang">
            
            <div class="row mb-3">
                <div class="col-md-12" style="position: relative;">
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
            </div>

            <div class="row mb-3" id="info-siswa" style="display: none;">
                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" id="kelas_siswa" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label">NISN</label>
                    <input type="text" class="form-control" id="nisn_siswa" readonly>
                </div>
            </div>

            <div class="row mb-3" id="tunggakan-section" style="display: none;">
                <div class="col-md-12">
                    <div class="alert alert-warning">
                        <h6><i class="bi bi-exclamation-triangle me-2"></i>Tunggakan Daftar Ulang</h6>
                        <div id="tunggakan-list"></div>
                        <div class="mt-2">
                            <strong>Total Tunggakan: <span id="total-tunggakan">Rp 0</span></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tahun" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('tahun') is-invalid @enderror" 
                            id="tahun" 
                            name="tahun" 
                            required>
                        <option value="">Pilih Tahun</option>
                        @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                            <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}/{{ $i + 1 }}</option>
                        @endfor
                    </select>
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="jumlah" class="form-label">Jumlah Pembayaran (Rp) <span class="text-danger">*</span></label>
                    <input type="number" 
                           class="form-control @error('jumlah') is-invalid @enderror" 
                           id="jumlah" 
                           name="jumlah" 
                           value="{{ old('jumlah') }}" 
                           min="0" 
                           step="0.01" 
                           required>
                    <small class="text-muted">Catatan: Pembayaran dapat dilakukan secara cicilan</small>
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
                    <input type="date" 
                           class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" 
                           name="tanggal" 
                           value="{{ old('tanggal', date('Y-m-d')) }}" 
                           required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                          id="keterangan" 
                          name="keterangan" 
                          rows="2" 
                          placeholder="Contoh: Cicilan ke-1, Cicilan ke-2, dll">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-info text-white">
                    <i class="bi bi-check-circle me-2"></i>Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let searchTimeout;
const siswaInput = document.getElementById('nama_siswa');
const siswaIdInput = document.getElementById('siswa_id');
const suggestionsDiv = document.getElementById('siswa-suggestions');
const infoSiswa = document.getElementById('info-siswa');
const tunggakanSection = document.getElementById('tunggakan-section');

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
    infoSiswa.style.display = 'flex';
    
    // Load tunggakan
    loadTunggakanDaftarUlang(siswa.id);
}

function loadTunggakanDaftarUlang(siswaId) {
    fetch(`{{ url('keuangan/api/tunggakan-daftar-ulang') }}/${siswaId}`)
        .then(response => response.json())
        .then(data => {
            if (data.tunggakan && data.tunggakan.length > 0) {
                let html = '<ul class="mb-0">';
                data.tunggakan.forEach(t => {
                    html += `<li>Tahun ${t.tahun}: Rp ${formatNumber(t.sisa)} (Rp ${formatNumber(t.nominal)} - Rp ${formatNumber(t.dibayar)})</li>`;
                });
                html += '</ul>';
                document.getElementById('tunggakan-list').innerHTML = html;
                document.getElementById('total-tunggakan').textContent = 'Rp ' + formatNumber(data.total);
                tunggakanSection.style.display = 'block';
            } else {
                tunggakanSection.style.display = 'none';
            }
        });
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

// Hide suggestions when clicking outside
document.addEventListener('click', function(e) {
    if (!siswaInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
        suggestionsDiv.style.display = 'none';
    }
});
</script>
@endpush

