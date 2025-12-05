@extends('layouts.app')

@section('title', 'Tambah Alumni - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-mortarboard me-2"></i>Tambah Alumni
    </h2>
    <a href="{{ route('alumni.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Kelulusan Siswa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('alumni.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tahun_lulus" class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('tahun_lulus') is-invalid @enderror" 
                           id="tahun_lulus" name="tahun_lulus" value="{{ old('tahun_lulus', date('Y')) }}" 
                           min="2000" max="2100" required>
                    @error('tahun_lulus')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <input type="text" class="form-control @error('keterangan') is-invalid @enderror" 
                           id="keterangan" name="keterangan" value="{{ old('keterangan') }}" 
                           placeholder="Contoh: Lulus dengan nilai terbaik">
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Pilih Siswa Kelas 9 yang Lulus <span class="text-danger">*</span></label>
                <p class="text-muted small mb-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Hanya siswa kelas 9 yang dapat diluluskan.
                </p>
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-sm table-hover">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th width="30">
                                    <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleAll()">
                                </th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswas as $siswa)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input siswa-checkbox" 
                                               name="siswa_id[]" value="{{ $siswa->id }}">
                                    </td>
                                    <td>{{ $siswa->nisn }}</td>
                                    <td>{{ $siswa->nama }}</td>
                                    <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3">
                                        <div class="alert alert-info mb-0">
                                            <i class="bi bi-info-circle me-2"></i>
                                            Tidak ada siswa kelas 9 yang aktif. Hanya siswa kelas 9 yang dapat diluluskan.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @error('siswa_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Perhatian:</strong> Siswa yang dipilih akan diubah statusnya menjadi "Lulus" dan dipindahkan ke data alumni. 
                Kelas siswa akan dihapus dan tidak dapat dikembalikan.
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('alumni.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.siswa-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll.checked);
}

function validateSelection() {
    const checkboxes = document.querySelectorAll('.siswa-checkbox:checked');
    if (checkboxes.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Pilih minimal satu siswa untuk diluluskan.',
            confirmButtonColor: '#B48EAD'
        });
        return false;
    }
    return true;
}

// Override form submit untuk SweetAlert
document.querySelector('form').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('.siswa-checkbox:checked');
    if (checkboxes.length === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Pilih minimal satu siswa untuk diluluskan.',
            confirmButtonColor: '#B48EAD'
        });
        return false;
    }
    
    // Tampilkan konfirmasi dengan SweetAlert
    e.preventDefault();
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        html: 'Yakin ingin meluluskan <strong>' + checkboxes.length + '</strong> siswa yang dipilih?<br><small class="text-muted">Status siswa akan diubah menjadi "Lulus" dan dipindahkan ke data alumni.</small>',
        showCancelButton: true,
        confirmButtonColor: '#B48EAD',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Luluskan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit form
            this.submit();
        }
    }.bind(this));
    
    return false;
});
</script>
@endpush
@endsection

