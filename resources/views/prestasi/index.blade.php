@extends('layouts.app')

@section('title', 'Prestasi - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-trophy me-2"></i>Prestasi
    </h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('prestasi.create') }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah
        </a>
    @endif
</div>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('prestasi.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="siswa_id" class="form-label">Siswa</label>
                <select class="form-select" id="siswa_id" name="siswa_id">
                    <option value="">Semua Siswa</option>
                    @foreach($siswas as $s)
                        <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="jenis_prestasi" class="form-label">Jenis Prestasi</label>
                <select class="form-select" id="jenis_prestasi" name="jenis_prestasi">
                    <option value="">Semua Jenis</option>
                    <option value="Akademik" {{ request('jenis_prestasi') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="Non-Akademik" {{ request('jenis_prestasi') == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
                    <option value="Olahraga" {{ request('jenis_prestasi') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                    <option value="Seni" {{ request('jenis_prestasi') == 'Seni' ? 'selected' : '' }}>Seni</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="tingkat" class="form-label">Tingkat</label>
                <select class="form-select" id="tingkat" name="tingkat">
                    <option value="">Semua Tingkat</option>
                    <option value="Sekolah" {{ request('tingkat') == 'Sekolah' ? 'selected' : '' }}>Sekolah</option>
                    <option value="Kecamatan" {{ request('tingkat') == 'Kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                    <option value="Kabupaten" {{ request('tingkat') == 'Kabupaten' ? 'selected' : '' }}>Kabupaten</option>
                    <option value="Provinsi" {{ request('tingkat') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                    <option value="Nasional" {{ request('tingkat') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                    <option value="Internasional" {{ request('tingkat') == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="tahun" class="form-label">Tahun</label>
                <input type="number" class="form-control" id="tahun" name="tahun" 
                       value="{{ request('tahun') }}" placeholder="Contoh: 2024" min="2000" max="2100">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('prestasi.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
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
                        <th>Siswa</th>
                        <th>Nama Prestasi</th>
                        <th>Jenis</th>
                        <th>Tingkat</th>
                        <th>Juara</th>
                        <th>Tanggal</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prestasis as $prestasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $prestasi->siswa->nama }}</td>
                            <td>{{ $prestasi->nama_prestasi }}</td>
                            <td><span class="badge bg-info">{{ $prestasi->jenis_prestasi }}</span></td>
                            <td><span class="badge bg-success">{{ $prestasi->tingkat }}</span></td>
                            <td><span class="badge bg-warning">{{ $prestasi->juara ?? '-' }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($prestasi->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $prestasi->tahun }}</td>
                            <td>
                                <a href="{{ route('prestasi.show', $prestasi) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('prestasi.edit', $prestasi) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('prestasi.destroy', $prestasi) }}" method="POST" class="d-inline delete-form" data-confirm-message="Yakin ingin menghapus prestasi ini?">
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
                            <td colspan="9" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
        </div>
    </div>
</div>
@endsection


