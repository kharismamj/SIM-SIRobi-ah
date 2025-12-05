@extends('layouts.app')

@section('title', 'Data Alumni - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-mortarboard me-2"></i>Data Alumni
    </h2>
    <div class="d-flex gap-2">
        @if(Auth::user()->canEdit())
            <a href="{{ route('alumni.create') }}" class="btn btn-lilac">
                <i class="bi bi-plus-circle me-2"></i>Tambah Alumni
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
        <form method="GET" action="{{ route('alumni.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       value="{{ request('nama') }}" placeholder="Cari nama...">
            </div>
            <div class="col-md-3">
                <label for="tahun_lulus" class="form-label">Tahun Lulus</label>
                <select class="form-select" id="tahun_lulus" name="tahun_lulus">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunLulus as $tahun)
                        <option value="{{ $tahun }}" {{ request('tahun_lulus') == $tahun ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="kelas_terakhir" class="form-label">Kelas Terakhir</label>
                <input type="text" class="form-control" id="kelas_terakhir" name="kelas_terakhir" 
                       value="{{ request('kelas_terakhir') }}" placeholder="Cari kelas...">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="{{ route('alumni.index') }}" class="btn btn-secondary">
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
                        <th>Nama</th>
                        <th>Kelas Terakhir</th>
                        <th>Tahun Lulus</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alumni as $a)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $a->siswa->nisn ?? '-' }}</td>
                            <td>{{ $a->siswa->nama ?? '-' }}</td>
                            <td>{{ $a->kelasTerakhir ? ($a->kelasTerakhir->nama_kelas ?? '-') : '-' }}</td>
                            <td>{{ $a->tahun_lulus }}</td>
                            <td>
                                <a href="{{ route('alumni.show', $a) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Data Kosong</strong> - Belum ada data alumni.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#B48EAD',
            timer: 5000,
            timerProgressBar: true,
            showConfirmButton: true
        });
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#B48EAD',
            showConfirmButton: true
        });
    });
</script>
@endif
@endpush
@endsection

