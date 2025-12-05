@extends('layouts.app')

@section('title', 'Data Kelas - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-building me-2"></i>Data Kelas
    </h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('kelas.create') }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah Kelas
        </a>
    @endif
</div>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">
            <i class="bi bi-funnel me-2"></i>Filter Pencarian
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('kelas.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="nama_kelas" class="form-label">Nama Kelas</label>
                <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" 
                       value="{{ request('nama_kelas') }}" placeholder="Cari nama kelas...">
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
                <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                <select class="form-select" id="wali_kelas_id" name="wali_kelas_id">
                    <option value="">Semua Wali Kelas</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ request('wali_kelas_id') == $guru->id ? 'selected' : '' }}>
                            {{ $guru->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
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
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas as $k)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $k->nama_kelas }}</td>
                            <td>Kelas {{ $k->tingkat }}</td>
                            <td>{{ $k->waliKelas->nama ?? '-' }}</td>
                            <td>
                                <a href="{{ route('kelas.show', $k) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('kelas.edit', $k) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('kelas.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="5" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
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
            html: '{{ session('error') }}',
            confirmButtonColor: '#B48EAD',
            showConfirmButton: true
        });
    });
</script>
@endif
@endpush
@endsection





