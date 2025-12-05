@extends('layouts.app')

@section('title', 'Tambah Nilai - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-star me-2"></i>Tambah Nilai
    </h2>
    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Input Nilai Kelas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('nilai.store') }}" method="POST" id="nilaiForm">
            @csrf
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="tugas_id" class="form-label">Tugas <span class="text-danger">*</span></label>
                    <select class="form-select @error('tugas_id') is-invalid @enderror" 
                            id="tugas_id" name="tugas_id" required>
                        <option value="">Pilih Tugas</option>
                        @foreach($tugas as $t)
                            <option value="{{ $t->id }}" 
                                    data-kelas="{{ $t->kelas_id }}"
                                    {{ old('tugas_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->judul }} 
                                @if($t->mapel)
                                    - {{ $t->mapel->nama_mapel }}
                                @endif
                                @if($t->kelas)
                                    ({{ $t->kelas->nama_kelas }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('tugas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="tanggal_dinilai" class="form-label">Tanggal Dinilai</label>
                    <input type="date" class="form-control @error('tanggal_dinilai') is-invalid @enderror" 
                           id="tanggal_dinilai" name="tanggal_dinilai" 
                           value="{{ old('tanggal_dinilai', date('Y-m-d')) }}">
                    @error('tanggal_dinilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Info Tugas -->
            <div id="tugasInfo" class="alert alert-info" style="display: none;">
                <h6 class="alert-heading mb-2"><i class="bi bi-info-circle me-2"></i>Informasi Tugas</h6>
                <div id="tugasInfoContent"></div>
            </div>

            <hr>

            <!-- Daftar Siswa -->
            <div id="siswaList" style="display: none;">
                <h5 class="mb-3">Daftar Siswa</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th width="150">Nilai</th>
                                <th width="200">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="siswaTableBody">
                            <!-- Data siswa akan diisi via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac" id="submitBtn" style="display: none;">
                    <i class="bi bi-save me-2"></i>Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tugasSelect = document.getElementById('tugas_id');
    const siswaList = document.getElementById('siswaList');
    const siswaTableBody = document.getElementById('siswaTableBody');
    const submitBtn = document.getElementById('submitBtn');
    const tugasInfo = document.getElementById('tugasInfo');
    const tugasInfoContent = document.getElementById('tugasInfoContent');
    
    tugasSelect.addEventListener('change', function() {
        const tugasId = this.value;
        
        if (tugasId) {
            // Fetch siswa berdasarkan tugas
            fetch(`{{ url('nilai/get-siswa') }}/${tugasId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Peringatan',
                            text: data.error,
                            confirmButtonColor: '#B48EAD'
                        });
                        siswaList.style.display = 'none';
                        submitBtn.style.display = 'none';
                        tugasInfo.style.display = 'none';
                        return;
                    }
                    
                    // Tampilkan info tugas
                    if (data.tugas) {
                        tugasInfoContent.innerHTML = `
                            <strong>Judul:</strong> ${data.tugas.judul}<br>
                            <strong>Mata Pelajaran:</strong> ${data.tugas.mapel}<br>
                            <strong>Kelas:</strong> ${data.tugas.kelas}
                        `;
                        tugasInfo.style.display = 'block';
                    }
                    
                    siswaTableBody.innerHTML = '';
                    
                    if (data.siswas && data.siswas.length > 0) {
                        data.siswas.forEach((siswa, index) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${index + 1}</td>
                                <td>${siswa.nisn}</td>
                                <td>${siswa.nama}</td>
                                <td>
                                    <input type="number" 
                                           class="form-control form-control-sm nilai-input" 
                                           name="nilai[${index}][nilai]" 
                                           min="0" 
                                           max="100" 
                                           step="0.01"
                                           placeholder="0-100"
                                           data-index="${index}">
                                    <input type="hidden" name="nilai[${index}][siswa_id]" value="${siswa.id}">
                                </td>
                                <td>
                                    <input type="text" 
                                           class="form-control form-control-sm" 
                                           name="nilai[${index}][keterangan]" 
                                           placeholder="Keterangan (opsional)">
                                </td>
                            `;
                            siswaTableBody.appendChild(row);
                        });
                        
                        siswaList.style.display = 'block';
                        submitBtn.style.display = 'block';
                    } else {
                        siswaList.style.display = 'none';
                        submitBtn.style.display = 'none';
                        Swal.fire({
                            icon: 'warning',
                            title: 'Peringatan',
                            text: 'Tidak ada siswa di kelas ini.',
                            confirmButtonColor: '#B48EAD'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan saat memuat data siswa.',
                        confirmButtonColor: '#dc3545'
                    });
                    siswaList.style.display = 'none';
                    submitBtn.style.display = 'none';
                    tugasInfo.style.display = 'none';
                });
        } else {
            siswaList.style.display = 'none';
            submitBtn.style.display = 'none';
            tugasInfo.style.display = 'none';
        }
    });
    
    // Validasi form sebelum submit
    document.getElementById('nilaiForm')?.addEventListener('submit', function(e) {
        const nilaiInputs = document.querySelectorAll('.nilai-input');
        let hasValue = false;
        
        nilaiInputs.forEach(input => {
            if (input.value && input.value.trim() !== '') {
                hasValue = true;
            }
        });
        
        if (!hasValue) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Minimal satu siswa harus memiliki nilai.',
                confirmButtonColor: '#B48EAD'
            });
            return false;
        }
    });
});
</script>
@endpush
