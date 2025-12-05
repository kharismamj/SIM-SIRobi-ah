@extends('layouts.app')

@section('title', 'Detail Program - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-bookmark-star me-2"></i>Detail Program
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('program.edit', $program) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('program.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Informasi Program</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label fw-bold">Nama Program</label>
                <p class="form-control-plaintext">{{ $program->nama }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label fw-bold">Icon</label>
                <div>
                    @if($program->icon)
                        <div class="d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: var(--lilac-400); border-radius: 50%;">
                            <i class="{{ $program->icon }} text-white" style="font-size: 2rem;"></i>
                        </div>
                        <p class="mt-2 text-muted"><code>{{ $program->icon }}</code></p>
                    @else
                        <span class="text-muted">Tidak ada icon</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <label class="form-label fw-bold">Deskripsi</label>
                <div class="form-control-plaintext" style="min-height: 100px;">
                    {!! nl2br(e($program->deskripsi)) !!}
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Urutan</label>
                <p class="form-control-plaintext">{{ $program->urutan }}</p>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Status</label>
                <p class="form-control-plaintext">
                    @if($program->status == 'aktif')
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </p>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Dibuat</label>
                <p class="form-control-plaintext">{{ $program->created_at->format('d F Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

