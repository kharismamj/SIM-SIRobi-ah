@extends('layouts.app')

@section('title', 'Tugas - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-journal-text me-2"></i>Tugas
    </h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('tugas.create') }}" class="btn btn-lilac">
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
        <form method="GET" action="{{ route('tugas.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" value="{{ request('judul') }}" placeholder="Cari judul...">
            </div>
            <div class="col-md-2">
                <label for="kelas_id" class="form-label">Kelas</label>
                <select class="form-select" id="kelas_id" name="kelas_id">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="mapel_id" class="form-label">Mapel</label>
                <select class="form-select" id="mapel_id" name="mapel_id">
                    <option value="">Semua Mapel</option>
                    @foreach($mapels as $m)
                        <option value="{{ $m->id }}" {{ request('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="guru_id" class="form-label">Guru</label>
                <select class="form-select" id="guru_id" name="guru_id">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ request('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="jenis" class="form-label">Jenis</label>
                <select class="form-select" id="jenis" name="jenis">
                    <option value="">Semua Jenis</option>
                    <option value="tugas" {{ request('jenis') == 'tugas' ? 'selected' : '' }}>Tugas</option>
                    <option value="ulangan" {{ request('jenis') == 'ulangan' ? 'selected' : '' }}>Ulangan</option>
                    <option value="praktik" {{ request('jenis') == 'praktik' ? 'selected' : '' }}>Praktik</option>
                    <option value="uts" {{ request('jenis') == 'uts' ? 'selected' : '' }}>UTS</option>
                    <option value="uas" {{ request('jenis') == 'uas' ? 'selected' : '' }}>UAS</option>
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('tugas.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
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
                        <th>Judul</th>
                        <th>Guru</th>
                        <th>Mapel</th>
                        <th>Kelas</th>
                        <th>Jenis</th>
                        <th>Tanggal Diberikan</th>
                        <th>Tenggat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tugas as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->judul }}</td>
                            <td>{{ $t->guru->nama ?? '-' }}</td>
                            <td>{{ $t->mapel->nama_mapel ?? '-' }}</td>
                            <td>{{ $t->kelas->nama_kelas ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary">{{ strtoupper($t->jenis) }}</span>
                            </td>
                            <td>{{ $t->tanggal_diberikan ? \Carbon\Carbon::parse($t->tanggal_diberikan)->format('d/m/Y') : '-' }}</td>
                            <td>{{ $t->tenggat ? \Carbon\Carbon::parse($t->tenggat)->format('d/m/Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('tugas.show', $t->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('tugas.edit', $t->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('tugas.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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

