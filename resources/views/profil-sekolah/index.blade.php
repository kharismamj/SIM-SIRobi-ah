@extends('layouts.app')

@section('title', 'Profil Sekolah - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-building me-2"></i>Profil Sekolah
    </h2>
    <a href="{{ route('profil-sekolah.edit') }}" class="btn btn-lilac">
        <i class="bi bi-pencil me-2"></i>Edit Profil
    </a>
</div>


<div class="row">
    <div class="col-md-12">
        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0"><i class="bi bi-book me-2"></i>Sejarah</h5>
            </div>
            <div class="card-body">
                @if($profil && $profil->sejarah)
                    <div class="text-justify">
                        {!! nl2br(e($profil->sejarah)) !!}
                    </div>
                @else
                    <p class="text-muted">Sejarah belum diisi. <a href="{{ route('profil-sekolah.edit') }}">Klik untuk mengisi</a></p>
                @endif
            </div>
        </div>

        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0"><i class="bi bi-eye me-2"></i>Visi</h5>
            </div>
            <div class="card-body">
                @if($profil && $profil->visi)
                    <p class="lead text-center italic">
                        "{{ $profil->visi }}"
                    </p>
                @else
                    <p class="text-muted">Visi belum diisi. <a href="{{ route('profil-sekolah.edit') }}">Klik untuk mengisi</a></p>
                @endif
            </div>
        </div>

        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0"><i class="bi bi-bullseye me-2"></i>Misi</h5>
            </div>
            <div class="card-body">
                @if($profil && $profil->misi)
                    <div class="text-justify">
                        {!! nl2br(e($profil->misi)) !!}
                    </div>
                @else
                    <p class="text-muted">Misi belum diisi. <a href="{{ route('profil-sekolah.edit') }}">Klik untuk mengisi</a></p>
                @endif
            </div>
        </div>

        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Struktur Organisasi</h5>
            </div>
            <div class="card-body">
                @if($profil && $profil->struktur_organisasi)
                    <div class="text-center">
                        <img src="{{ asset('storage/' . $profil->struktur_organisasi) }}" 
                             alt="Struktur Organisasi" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-width: 100%; height: auto;">
                    </div>
                @else
                    <p class="text-muted text-center">Struktur organisasi belum diunggah. <a href="{{ route('profil-sekolah.edit') }}">Klik untuk mengunggah</a></p>
                @endif
            </div>
        </div>

        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0"><i class="bi bi-cash-stack me-2"></i>Biaya Daftar Ulang</h5>
            </div>
            <div class="card-body">
                @if($profil && $profil->gambar_biaya_daftar_ulang)
                    <div class="text-center">
                        <img src="{{ asset('storage/' . $profil->gambar_biaya_daftar_ulang) }}" 
                             alt="Biaya Daftar Ulang" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-width: 100%; height: auto;">
                    </div>
                @else
                    <p class="text-muted text-center">Gambar biaya daftar ulang belum diunggah. <a href="{{ route('profil-sekolah.edit') }}">Klik untuk mengunggah</a></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

