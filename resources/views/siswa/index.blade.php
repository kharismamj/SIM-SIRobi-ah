@extends('layouts.app')

@section('title', 'Data Siswa - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-people me-2"></i>Data Siswa
    </h2>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-success text-white" data-bs-toggle="modal" data-bs-target="#exportModal">
            <i class="bi bi-download me-2"></i>Export Excel
        </button>
        @if(Auth::user()->canEdit())
            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload me-2"></i>Import Excel
            </button>
            <a href="{{ route('siswa.create') }}" class="btn btn-lilac">
                <i class="bi bi-plus-circle me-2"></i>Tambah Siswa
            </a>
        @endif
    </div>
</div>
<p class="text-muted small mt-n2 mb-4">
    <i class="bi bi-info-circle me-1"></i>
    File export & template otomatis mengatur tipe data: tanggal bertipe <em>Date</em>, kolom angka panjang (NISN/NIK) bertipe teks agar tidak berubah.
</p>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">
            <i class="bi bi-funnel me-2"></i>Filter Pencarian
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('siswa.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       value="{{ request('nama') }}" placeholder="Cari nama...">
            </div>
            <div class="col-md-2">
                <label for="nisn" class="form-label">NISN</label>
                <input type="text" class="form-control" id="nisn" name="nisn" 
                       value="{{ request('nisn') }}" placeholder="Cari NISN...">
            </div>
            <div class="col-md-2">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                    <option value="">Semua</option>
                    <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>NISM</th>
                        <th>NISPP</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Umur</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $siswa)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $siswa->nisn }}</td>
                            <td>{{ $siswa->nism }}</td>
                            <td>{{ $siswa->nispp }}</td>
                            <td>{{ $siswa->nik }}</td>
                            <td>{{ $siswa->nama }}</td>
                            <td>{{ $siswa->jenis_kelamin }}</td>
                            <td>
                                @if($siswa->tanggal_lahir)
                                    {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->age }} tahun
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>
                                <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Data Kosong</strong> - Belum ada data siswa. Silakan tambah data siswa terlebih dahulu.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('siswa.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File Excel</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Format: XLSX, XLS, atau CSV (Max: 2MB)</small>
                    </div>
                    <div class="alert alert-info small">
                        <strong>Petunjuk Pengisian:</strong>
                        <ul class="mb-0 ps-3">
                            <li>Gunakan template terbaru. Kolom tanggal otomatis bertipe <em>Date</em>, kolom lain bertipe teks agar angka panjang (NISN/NIK) tidak berubah.</li>
                            <li>Terdapat baris contoh pada template. Hapus baris contoh sebelum mengunggah.</li>
                            <li>Wajib isi: NISN, NISM, NIK, Nama, Jenis Kelamin (<code>Laki-laki</code>/<code>Perempuan</code>), Tempat &amp; Tanggal Lahir, Nama Ayah &amp; Ibu.</li>
                            <li>Pastikan nama kelas persis dengan data di sistem (contoh: <code>VII A</code>).</li>
                        </ul>
                    </div>
                    <div class="mb-2">
                        <a href="{{ route('siswa.template') }}" class="btn btn-sm btn-outline-success" id="downloadTemplateBtn">
                            <i class="bi bi-download me-1"></i>Download Template
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-lilac">
                        <i class="bi bi-upload me-2"></i>Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Export -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportModalLabel">Export Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('siswa.export') }}" method="GET" id="exportForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">Pilih Kelas (Opsional)</label>
                        <select class="form-select" id="kelas_id" name="kelas_id">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Kosongkan untuk export semua siswa</small>
                    </div>
                    <div class="alert alert-info small">
                        <strong>Informasi Export:</strong>
                        <ul class="mb-0 ps-3">
                            <li>Kolom tanggal lahir otomatis bertipe <em>Date</em>.</li>
                            <li>Seluruh kolom numerik (NISN, NIK, dll.) dipaksa ke teks sehingga tidak terpotong nol di depan.</li>
                            <li>File hasil export siap digunakan sebagai referensi atau diolah kembali di Excel.</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-download me-2"></i>Export
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Handle download template dengan notifikasi
    const downloadTemplateBtn = document.getElementById('downloadTemplateBtn');
    if (downloadTemplateBtn) {
        downloadTemplateBtn.addEventListener('click', function(e) {
            // Biarkan link berfungsi normal untuk download (jangan prevent default)
            // Setelah beberapa detik, tampilkan notifikasi
            setTimeout(function() {
                // Buat toast notification
                const toast = document.createElement('div');
                toast.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3';
                toast.style.zIndex = '9999';
                toast.innerHTML = `
                    <i class="bi bi-check-circle me-2"></i>Template berhasil diunduh!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(toast);
                
                // Auto remove setelah 3 detik
                setTimeout(function() {
                    toast.remove();
                }, 3000);
            }, 1500);
        });
    }

    // Handle export form dengan notifikasi
    document.getElementById('exportForm')?.addEventListener('submit', function(e) {
        // Biarkan form submit normal untuk download
        // Setelah download, tampilkan notifikasi
        setTimeout(function() {
            // Tutup modal
            const exportModal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
            if (exportModal) {
                exportModal.hide();
            }
            
            // Buat toast notification
            const toast = document.createElement('div');
            toast.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
                <i class="bi bi-check-circle me-2"></i>Data berhasil diexport!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(toast);
            
            // Auto remove setelah 3 detik
            setTimeout(function() {
                toast.remove();
            }, 3000);
        }, 500);
    });
</script>
@endpush
@endsection





