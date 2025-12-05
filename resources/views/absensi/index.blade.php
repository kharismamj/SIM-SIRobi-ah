@extends('layouts.app')

@section('title', 'Absensi - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-clipboard-check me-2"></i>Absensi</h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('absensi.create') }}" class="btn btn-lilac"><i class="bi bi-plus-circle me-2"></i>Tambah</a>
    @endif
</div>

<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('absensi.index') }}" class="row g-3">
            <div class="col-md-3">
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
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="Izin" {{ request('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                    <option value="Sakit" {{ request('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="Alpa" {{ request('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="tanggal_dari" class="form-label">Tanggal Dari</label>
                <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-2">
                <label for="tanggal_sampai" class="form-label">Tanggal Sampai</label>
                <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-1 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('absensi.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead><tr><th>No</th><th>Tanggal</th><th>Siswa</th><th>Mapel</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($absensis as $absensi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $absensi->tanggal ? \Carbon\Carbon::parse($absensi->tanggal)->format('d F Y') : '-' }}</td>
                        <td>{{ $absensi->siswa->nama }}</td>
                        <td>{{ $absensi->mapel->nama_mapel }}</td>
                        <td>
                            <span class="badge @if($absensi->status == 'Hadir') bg-success @elseif($absensi->status == 'Izin') bg-info @elseif($absensi->status == 'Sakit') bg-warning @else bg-danger @endif">
                                {{ $absensi->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('absensi.show', $absensi) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="bi bi-eye"></i></a>
                            @if(Auth::user()->canEdit())
                                <a href="{{ route('absensi.edit', $absensi) }}" class="btn btn-sm btn-warning text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('absensi.destroy', $absensi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection





