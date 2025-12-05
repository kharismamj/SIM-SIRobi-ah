@extends('layouts.app')

@section('title', 'Data Guru - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-person-badge me-2"></i>Data Guru
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('guru.export') }}" class="btn btn-success text-white">
            <i class="bi bi-download me-2"></i>Export Excel
        </a>
        @if(Auth::user()->canEdit())
            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload me-2"></i>Import Excel
            </button>
            <a href="{{ route('guru.create') }}" class="btn btn-lilac">
                <i class="bi bi-plus-circle me-2"></i>Tambah Guru
            </a>
        @endif
    </div>
</div>
<p class="text-muted small mt-n2 mb-4">
    <i class="bi bi-info-circle me-1"></i>
    File export & template sudah menggunakan format tanggal <code>YYYY-MM-DD</code> dan kolom teks untuk menjaga data (misal NIK, NIPY) tidak berubah.
</p>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">
            <i class="bi bi-funnel me-2"></i>Filter Pencarian
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('guru.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       value="{{ request('nama') }}" placeholder="Cari nama...">
            </div>
            <div class="col-md-2">
                <label for="nipy" class="form-label">NIPY</label>
                <input type="text" class="form-control" id="nipy" name="nipy" 
                       value="{{ request('nipy') }}" placeholder="Cari NIPY...">
            </div>
            <div class="col-md-2">
                <label for="nik" class="form-label">NIK</label>
                <input type="text" class="form-control" id="nik" name="nik"
                       value="{{ request('nik') }}" placeholder="Cari NIK...">
            </div>
            <div class="col-md-2">
                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                       value="{{ request('tempat_lahir') }}" placeholder="Cari tempat lahir...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="Cuti" {{ request('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                    <option value="Mutasi" {{ request('status') == 'Mutasi' ? 'selected' : '' }}>Mutasi</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="{{ route('guru.index') }}" class="btn btn-secondary">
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
                        <th>NIPY</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat/Tgl Lahir</th>
                        <th>Umur</th>
                        <th>TMT</th>
                        <th>NIK</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gurus as $guru)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $guru->nipy }}</td>
                            <td>{{ $guru->nama }}</td>
                            <td>{{ $guru->jenis_kelamin }}</td>
                            <td>
                                {{ $guru->tempat_lahir ?? '-' }}<br>
                                <small class="text-muted">
                                    {{ $guru->tanggal_lahir ? $guru->tanggal_lahir->format('d M Y') : '-' }}
                                </small>
                            </td>
                            <td>{{ $guru->umur ? $guru->umur . ' th' : '-' }}</td>
                            <td>{{ $guru->tmt ? $guru->tmt->format('d M Y') : '-' }}</td>
                            <td>{{ $guru->nik ?? '-' }}</td>
                            <td>
                                <span class="badge 
                                    @if($guru->status == 'Aktif') bg-success
                                    @elseif($guru->status == 'Cuti') bg-warning
                                    @elseif($guru->status == 'Mutasi') bg-info
                                    @else bg-secondary
                                    @endif">
                                    {{ $guru->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('guru.show', $guru) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('guru.edit', $guru) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('guru.destroy', $guru) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="7" class="text-center py-4">
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Data Kosong</strong> - Belum ada data guru. Silakan tambah data guru terlebih dahulu.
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
                <h5 class="modal-title" id="importModalLabel">Import Data Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('guru.import') }}" method="POST" enctype="multipart/form-data">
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
                            <li>Gunakan template terbaru. Kolom tanggal sudah diset bertipe <em>Date</em> (format <code>YYYY-MM-DD</code>), kolom lainnya bertipe teks agar angka tidak berubah.</li>
                            <li>Terdapat baris contoh pada template. Hapus baris tersebut saat akan mengunggah data.</li>
                            <li>Biarkan kolom NIPY kosong. Sistem akan otomatis mengisi setelah guru melewati 1 tahun sejak TMT.</li>
                            <li>Isi Jenis Kelamin dengan <code>Laki-laki</code> atau <code>Perempuan</code>; Status dengan <code>Aktif</code>, <code>Tidak Aktif</code>, <code>Cuti</code>, atau <code>Mutasi</code>.</li>
                        </ul>
                    </div>
                    <div class="mb-2">
                        <a href="{{ route('guru.template') }}" class="btn btn-sm btn-outline-success" id="downloadTemplateBtn">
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

    // Handle export dengan notifikasi
    const exportBtn = document.querySelector('a.btn-success[href*="export"]');
    if (exportBtn) {
        exportBtn.addEventListener('click', function(e) {
            // Biarkan link berfungsi normal untuk download
            // Setelah download, tampilkan notifikasi
            setTimeout(function() {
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
    }
</script>
@endpush
@endsection





