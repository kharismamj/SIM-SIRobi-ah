@extends('layouts.app')

@section('title', 'Raport - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-file-earmark-text me-2"></i>Raport
    </h2>
    <div class="d-flex gap-2">
        @if(Auth::user()->canEdit())
            <a href="{{ route('raport.config') }}" class="btn btn-info text-white">
                <i class="bi bi-gear me-2"></i>Konfigurasi
            </a>
            <a href="{{ route('raport.create') }}" class="btn btn-lilac">
                <i class="bi bi-plus-circle me-2"></i>Tambah
            </a>
        @endif
    </div>
</div>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('raport.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="siswa_id" class="form-label">Siswa</label>
                <select class="form-select" id="siswa_id" name="siswa_id">
                    <option value="">Semua Siswa</option>
                    @foreach($siswas as $s)
                        <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="semester" class="form-label">Semester</label>
                <select class="form-select" id="semester" name="semester">
                    <option value="">Semua Semester</option>
                    <option value="1" {{ request('semester') == '1' ? 'selected' : '' }}>Semester 1</option>
                    <option value="2" {{ request('semester') == '2' ? 'selected' : '' }}>Semester 2</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ request('tahun_ajaran') }}" placeholder="Contoh: 2024/2025">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('raport.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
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
                        <th>Kelas</th>
                        <th>Semester</th>
                        <th>Tahun Ajaran</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($raports as $raport)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $raport->siswa->nama }}</td>
                            <td>{{ $raport->kelas->nama_kelas }}</td>
                            <td>
                                <span class="badge bg-info">{{ $raport->semester }}</span>
                            </td>
                            <td>{{ $raport->tahun_ajaran }}</td>
                            <td>{{ $raport->tanggal_raport ? \Carbon\Carbon::parse($raport->tanggal_raport)->format('d/m/Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('raport.show', $raport) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('raport.cetak', $raport) }}" class="btn btn-sm btn-success text-white" target="_blank" title="Cetak">
                                    <i class="bi bi-printer"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('raport.edit', $raport) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('raport.destroy', $raport) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="7" class="text-center">Tidak ada data</td>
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

