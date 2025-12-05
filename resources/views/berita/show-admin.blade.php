@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Detail Berita - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-newspaper me-2"></i>Detail Berita
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('berita.edit', $berita->id) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('berita.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">Informasi Berita</h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="200">Judul</th>
                <td><strong>{{ $berita->judul }}</strong></td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $berita->tanggal->format('d F Y') }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if($berita->status == 'Published')
                        <span class="badge bg-success">Published</span>
                    @else
                        <span class="badge bg-secondary">Draft</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Ringkasan</th>
                <td>{{ $berita->ringkasan }}</td>
            </tr>
            <tr>
                <th>Gambar</th>
                <td>
                    @if($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" style="max-width: 400px; border-radius: 5px;" onerror="this.onerror=null; this.src='{{ asset('images/logo-mts.png') }}';">
                        <br><small class="text-muted">Path: {{ $berita->gambar }}</small>
                    @else
                        <span class="text-muted">Tidak ada gambar</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Isi Berita</th>
                <td>
                    <div style="white-space: pre-wrap;">{{ $berita->isi }}</div>
                </td>
            </tr>
            <tr>
                <th>Tanggal Dibuat</th>
                <td>{{ $berita->created_at->format('d F Y H:i') }}</td>
            </tr>
            <tr>
                <th>Terakhir Diupdate</th>
                <td>{{ $berita->updated_at->format('d F Y H:i') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection

