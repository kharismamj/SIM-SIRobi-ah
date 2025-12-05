@extends('layouts.app')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Pengumuman - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-megaphone me-2"></i>Pengumuman
    </h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('pengumuman.create') }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah Pengumuman
        </a>
    @endif
</div>

<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Pencarian</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('pengumuman.index') }}" class="row g-3">
            <div class="col-md-10">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" value="{{ request('judul') }}" placeholder="Cari judul pengumuman...">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2 flex-wrap">
                <button type="submit" class="btn btn-lilac flex-shrink-0"><i class="bi bi-search me-2"></i>Cari</button>
                <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary flex-shrink-0"><i class="bi bi-arrow-clockwise me-2"></i>Reset</a>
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
                        <th>Isi</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengumumans as $pengumuman)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $pengumuman->judul }}</strong></td>
                            <td>{{ Str::limit(strip_tags($pengumuman->isi), 80) }}</td>
                            <td>{{ $pengumuman->user->name ?? '-' }}</td>
                            <td>{{ $pengumuman->created_at ? $pengumuman->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>
                                <a href="{{ route('pengumuman.show', $pengumuman) }}" class="btn btn-sm btn-info text-white" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(Auth::user()->canEdit())
                                    <a href="{{ route('pengumuman.edit', $pengumuman) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('pengumuman.destroy', $pengumuman) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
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
                            <td colspan="6" class="text-center py-4">
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Data Kosong</strong> - Belum ada pengumuman.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

