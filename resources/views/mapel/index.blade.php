@extends('layouts.app')

@section('title', 'Mata Pelajaran - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-book me-2"></i>Mata Pelajaran</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('mapel.export') }}" class="btn btn-success text-white">
            <i class="bi bi-download me-2"></i>Export Excel
        </a>
        @if(Auth::user()->canEdit())
            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload me-2"></i>Import Excel
            </button>
            <a href="{{ route('mapel.create') }}" class="btn btn-lilac">
                <i class="bi bi-plus-circle me-2"></i>Tambah
            </a>
        @endif
    </div>
</div>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">
            <i class="bi bi-funnel me-2"></i>Filter Pencarian
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('mapel.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="nama_mapel" class="form-label">Nama Mapel</label>
                <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" 
                       value="{{ request('nama_mapel') }}" placeholder="Cari nama mapel...">
            </div>
            <div class="col-md-2">
                <label for="kode_mapel" class="form-label">Kode Mapel</label>
                <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" 
                       value="{{ request('kode_mapel') }}" placeholder="Cari kode...">
            </div>
            <div class="col-md-2">
                <label for="tingkat" class="form-label">Tingkat</label>
                <select class="form-select" id="tingkat" name="tingkat">
                    <option value="">Semua Tingkat</option>
                    <option value="7" {{ request('tingkat') == '7' ? 'selected' : '' }}>Kelas 7</option>
                    <option value="8" {{ request('tingkat') == '8' ? 'selected' : '' }}>Kelas 8</option>
                    <option value="9" {{ request('tingkat') == '9' ? 'selected' : '' }}>Kelas 9</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="guru_id" class="form-label">Guru Pengampu</label>
                <select class="form-select" id="guru_id" name="guru_id">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ request('guru_id') == $guru->id ? 'selected' : '' }}>
                            {{ $guru->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="{{ route('mapel.index') }}" class="btn btn-secondary">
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
                <thead><tr><th>No</th><th>Kode</th><th>Nama Mapel</th><th>Guru</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($mapels as $mapel)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $mapel->kode_mapel }}</td>
                        <td>{{ $mapel->nama_mapel }}</td>
                        <td>{{ $mapel->guru->nama ?? '-' }}</td>
                        <td>
                            <a href="{{ route('mapel.show', $mapel) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="bi bi-eye"></i></a>
                            @if(Auth::user()->canEdit())
                                <a href="{{ route('mapel.edit', $mapel) }}" class="btn btn-sm btn-warning text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('mapel.destroy', $mapel) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Data Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('mapel.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File Excel</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Format: XLSX, XLS, atau CSV (Max: 2MB)</small>
                    </div>
                    <div class="alert alert-info">
                        <strong>Format Excel yang diperlukan:</strong><br>
                        Kolom: Kode Mapel, Nama Mapel, Tingkat, Keterangan, Guru Pengampu<br>
                        <small>Baris pertama adalah header. Kode Mapel harus unique.</small>
                    </div>
                    <div class="mb-2">
                        <a href="{{ route('mapel.export') }}" class="btn btn-sm btn-outline-success">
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
@endsection





