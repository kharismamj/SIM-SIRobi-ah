@extends('layouts.app')

@section('title', 'Detail Pengumuman - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-megaphone me-2"></i>Detail Pengumuman
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('pengumuman.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
        <a href="{{ route('pengumuman.edit', $pengumuman) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <form action="{{ route('pengumuman.destroy', $pengumuman) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-2"></i>Hapus
            </button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h4 class="mb-0">{{ $pengumuman->judul }}</h4>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>
                                <strong>Dibuat oleh:</strong> {{ $pengumuman->user->name ?? '-' }}
                            </small>
                        </div>
                        <div>
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                <strong>Tanggal:</strong> {{ $pengumuman->created_at ? $pengumuman->created_at->format('d F Y, H:i') : '-' }}
                            </small>
                        </div>
                    </div>
                    <hr>
                </div>
                
                <div class="pengumuman-content">
                    {!! nl2br(e($pengumuman->isi)) !!}
                </div>

                @if($pengumuman->updated_at && $pengumuman->updated_at != $pengumuman->created_at)
                <div class="mt-4 pt-3 border-top">
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1"></i>
                        <strong>Terakhir diupdate:</strong> {{ $pengumuman->updated_at->format('d F Y, H:i') }}
                    </small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.pengumuman-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
    white-space: pre-wrap;
    word-wrap: break-word;
}
</style>
@endsection

