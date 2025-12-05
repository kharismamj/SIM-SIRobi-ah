@extends('layouts.app')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Saran - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-chat-left-text me-2"></i>Saran
    </h2>
    <a href="{{ route('saran.create') }}" class="btn btn-lilac">
        <i class="bi bi-plus-circle me-2"></i>Tambah Saran
    </a>
</div>


@if(Auth::user()->isAdmin())
<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('saran.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ request('nama') }}" placeholder="Cari nama...">
            </div>
            <div class="col-md-4">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" value="{{ request('judul') }}" placeholder="Cari judul...">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="Baru" {{ request('status') == 'Baru' ? 'selected' : '' }}>Baru</option>
                    <option value="Dibaca" {{ request('status') == 'Dibaca' ? 'selected' : '' }}>Dibaca</option>
                    <option value="Dijawab" {{ request('status') == 'Dijawab' ? 'selected' : '' }}>Dijawab</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('saran.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        @if(Auth::user()->isAdmin())
                            <th>Nama</th>
                            <th>Email</th>
                        @endif
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sarans as $saran)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            @if(Auth::user()->isAdmin())
                                <td>{{ $saran->nama }}</td>
                                <td>{{ $saran->email }}</td>
                            @endif
                            <td>{{ Str::limit($saran->judul, 50) }}</td>
                            <td>
                                @if($saran->status == 'Baru')
                                    <span class="badge bg-danger">{{ $saran->status }}</span>
                                @elseif($saran->status == 'Dibaca')
                                    <span class="badge bg-warning">{{ $saran->status }}</span>
                                @else
                                    <span class="badge bg-success">{{ $saran->status }}</span>
                                @endif
                            </td>
                            <td>{{ $saran->created_at ? $saran->created_at->format('d/m/Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('saran.show', $saran) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->isAdmin())
                                    <form action="{{ route('saran.destroy', $saran) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="{{ Auth::user()->isAdmin() ? '7' : '5' }}" class="text-center">
                                @if(Auth::user()->isAdmin())
                                    Tidak ada data
                                @else
                                    Belum ada saran yang Anda kirim. Silakan klik tombol "Tambah Saran" untuk mengirim saran.
                                @endif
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
@endsection

