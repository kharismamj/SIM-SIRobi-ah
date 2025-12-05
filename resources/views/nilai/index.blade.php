@extends('layouts.app')

@section('title', 'Nilai - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-star me-2"></i>Nilai
    </h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('nilai.create') }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah
        </a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('show_regenerate_notice') && session('raports') && count(session('raports')) > 0)
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Perhatian!</h6>
    <p class="mb-2">Nilai tugas telah diubah. Untuk memperbarui nilai di raport, silakan regenerate raport terkait:</p>
    <div class="d-flex flex-wrap gap-2">
        @foreach(session('raports') as $raport)
            <a href="{{ route('raport.edit', $raport['id']) }}" class="btn btn-sm btn-warning text-white">
                <i class="bi bi-arrow-clockwise me-1"></i>Regenerate Raport: {{ $raport['siswa_nama'] }} ({{ $raport['semester'] }})
            </a>
        @endforeach
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('nilai.index') }}" class="row g-3">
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
                <label for="siswa_id" class="form-label">Siswa</label>
                <select class="form-select" id="siswa_id" name="siswa_id">
                    <option value="">Semua Siswa</option>
                    @foreach($siswas as $s)
                        <option value="{{ $s->id }}" {{ request('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="tugas_id" class="form-label">Tugas</label>
                <select class="form-select" id="tugas_id" name="tugas_id">
                    <option value="">Semua Tugas</option>
                    @foreach($tugas as $t)
                        <option value="{{ $t->id }}" {{ request('tugas_id') == $t->id ? 'selected' : '' }}>{{ $t->judul }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="nilai_min" class="form-label">Nilai Min</label>
                <input type="number" class="form-control" id="nilai_min" name="nilai_min" value="{{ request('nilai_min') }}" min="0" max="100">
            </div>
            <div class="col-md-2">
                <label for="nilai_max" class="form-label">Nilai Max</label>
                <input type="number" class="form-control" id="nilai_max" name="nilai_max" value="{{ request('nilai_max') }}" min="0" max="100">
            </div>
            <div class="col-md-1 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('nilai.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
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
                        <th>Tugas</th>
                        <th>Nilai</th>
                        <th>Tanggal Dinilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilais as $nilai)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $nilai->siswa->nama ?? '-' }}</td>
                            <td>{{ $nilai->tugas->judul ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $nilai->nilai >= 80 ? 'bg-success' : ($nilai->nilai >= 60 ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $nilai->nilai }}
                                </span>
                            </td>
                            <td>{{ $nilai->tanggal_dinilai ? \Carbon\Carbon::parse($nilai->tanggal_dinilai)->format('d/m/Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('nilai.show', $nilai) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('nilai.edit', $nilai) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('nilai.destroy', $nilai) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="6" class="text-center">Tidak ada data</td>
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




