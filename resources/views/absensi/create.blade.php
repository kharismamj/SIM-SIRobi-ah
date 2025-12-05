@extends('layouts.app')

@section('title', 'Tambah Absensi - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-clipboard-check me-2"></i>Tambah Absensi
    </h2>
    <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>


<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Presensi Kelas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('absensi.store') }}" method="POST" id="absensiForm">
            @csrf
            
            <div class="row mb-4">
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
                    <label for="mapel_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('mapel_id') is-invalid @enderror" 
                            id="mapel_id" name="mapel_id" required>
                        <option value="">Pilih Mata Pelajaran</option>
                        @foreach($mapels as $m)
                            <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('mapel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" name="tanggal" 
                           value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>

            <!-- Daftar Siswa -->
            <div id="siswaList" style="display: none;">
                <h5 class="mb-3">Daftar Siswa</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th width="150">Hadir</th>
                                <th width="200">Tidak Hadir</th>
                            </tr>
                        </thead>
                        <tbody id="siswaTableBody">
                            <!-- Data siswa akan diisi via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac" id="submitBtn" style="display: none;">
                    <i class="bi bi-save me-2"></i>Simpan Absensi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelasSelect = document.getElementById('kelas_id');
    const siswaList = document.getElementById('siswaList');
    const siswaTableBody = document.getElementById('siswaTableBody');
    const submitBtn = document.getElementById('submitBtn');
    
    kelasSelect.addEventListener('change', function() {
        const kelasId = this.value;
        
        if (kelasId) {
            // Fetch siswa berdasarkan kelas
            fetch(`{{ url('absensi/get-siswa') }}/${kelasId}`)
                .then(response => response.json())
                .then(data => {
                    siswaTableBody.innerHTML = '';
                    
                    if (data.length > 0) {
                        data.forEach((siswa, index) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${index + 1}</td>
                                <td>${siswa.nisn}</td>
                                <td>${siswa.nama}</td>
                                <td class="text-center">
                                    <div class="form-check">
                                        <input type="radio" 
                                               name="absensi[${index}][status]" 
                                               value="Hadir" 
                                               class="form-check-input status-radio" 
                                               id="radio_${index}"
                                               data-index="${index}"
                                               checked>
                                        <label class="form-check-label" for="radio_${index}">Hadir</label>
                                    </div>
                                    <input type="hidden" name="absensi[${index}][siswa_id]" value="${siswa.id}">
                                </td>
                                <td>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-secondary toggle-absent-btn" 
                                            data-index="${index}"
                                            style="display: block;">
                                        Tidak Hadir
                                    </button>
                                    <select class="form-select form-select-sm status-select" 
                                            id="select_${index}"
                                            data-index="${index}"
                                            style="display: none;">
                                        <option value="">Pilih Alasan</option>
                                        <option value="Izin">Izin</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Alpa">Alpa</option>
                                    </select>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary toggle-present-btn" 
                                            data-index="${index}"
                                            style="display: none;">
                                        Kembali ke Hadir
                                    </button>
                                </td>
                            `;
                            siswaTableBody.appendChild(row);
                        });
                        
                        siswaList.style.display = 'block';
                        submitBtn.style.display = 'block';
                        
                        // Setup radio button dan select behavior
                        setupStatusToggle();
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
                });
        } else {
            siswaList.style.display = 'none';
            submitBtn.style.display = 'none';
        }
    });
    
    function setupStatusToggle() {
        // Setup untuk tombol "Tidak Hadir"
        document.querySelectorAll('.toggle-absent-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const radio = document.getElementById(`radio_${index}`);
                const select = document.getElementById(`select_${index}`);
                const absentBtn = this;
                const presentBtn = document.querySelector(`.toggle-present-btn[data-index="${index}"]`);
                
                // Uncheck radio dan sembunyikan
                radio.checked = false;
                radio.removeAttribute('name');
                
                // Tampilkan select dan sembunyikan tombol
                select.style.display = 'block';
                select.focus();
                absentBtn.style.display = 'none';
                presentBtn.style.display = 'block';
            });
        });
        
        // Setup untuk tombol "Kembali ke Hadir"
        document.querySelectorAll('.toggle-present-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const radio = document.getElementById(`radio_${index}`);
                const select = document.getElementById(`select_${index}`);
                const absentBtn = document.querySelector(`.toggle-absent-btn[data-index="${index}"]`);
                const presentBtn = this;
                
                // Check radio dan set name
                radio.checked = true;
                radio.setAttribute('name', `absensi[${index}][status]`);
                
                // Sembunyikan select dan reset value
                select.style.display = 'none';
                select.removeAttribute('name');
                select.value = '';
                
                // Tampilkan tombol tidak hadir, sembunyikan tombol kembali
                absentBtn.style.display = 'block';
                presentBtn.style.display = 'none';
            });
        });
        
        // Setup untuk select - saat dipilih, pastikan name attribute ada
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const index = this.getAttribute('data-index');
                const radio = document.getElementById(`radio_${index}`);
                
                if (this.value) {
                    radio.checked = false;
                    radio.removeAttribute('name');
                    this.setAttribute('name', `absensi[${index}][status]`);
                }
            });
        });
        
        // Setup untuk radio button - saat dipilih, pastikan select direset
        document.querySelectorAll('.status-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                const index = this.getAttribute('data-index');
                const select = document.getElementById(`select_${index}`);
                const absentBtn = document.querySelector(`.toggle-absent-btn[data-index="${index}"]`);
                const presentBtn = document.querySelector(`.toggle-present-btn[data-index="${index}"]`);
                
                if (this.checked) {
                    select.style.display = 'none';
                    select.removeAttribute('name');
                    select.value = '';
                    this.setAttribute('name', `absensi[${index}][status]`);
                    
                    // Tampilkan tombol tidak hadir, sembunyikan tombol kembali
                    if (absentBtn) absentBtn.style.display = 'block';
                    if (presentBtn) presentBtn.style.display = 'none';
                }
            });
        });
    }
});
</script>
@endpush
