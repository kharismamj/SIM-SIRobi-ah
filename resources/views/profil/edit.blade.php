@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Edit Profil - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Profil
    </h2>
    <a href="{{ route('profil.show') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Form Edit Profil</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="{{ $user->email }}" readonly style="background-color: #e9ecef;">
                            <small class="text-muted">Email tidak dapat diubah</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="avatar" class="form-label">Foto Profil</label>
                        @if($user->avatar)
                            <div class="mb-2">
                                @if(str_starts_with($user->avatar, 'http'))
                                    <img src="{{ $user->avatar }}" alt="Foto Profil" class="img-thumbnail rounded-circle" style="max-width: 150px; max-height: 150px; object-fit: cover;">
                                @else
                                    <img src="{{ Storage::url($user->avatar) }}" alt="Foto Profil" class="img-thumbnail rounded-circle" style="max-width: 150px; max-height: 150px; object-fit: cover;">
                                @endif
                                <p class="text-muted small mb-0">Foto saat ini</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                               id="avatar" name="avatar" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB). Kosongkan jika tidak ingin mengubah foto.</small>
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <h6 class="mb-3">Ubah Password (Opsional)</h6>
                    @if($user->google_id && !$user->password)
                        <div class="alert alert-info mb-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Anda login menggunakan Google. Isi password baru untuk membuat password lokal.
                        </div>
                    @endif
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" name="current_password" 
                                   {{ !$user->password ? 'disabled' : '' }}>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                @if(!$user->password)
                                    Tidak diperlukan untuk akun Google
                                @else
                                    Kosongkan jika tidak ingin mengubah password
                                @endif
                            </small>
                        </div>
                        <div class="col-md-6">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                   id="new_password" name="new_password">
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimal 8 karakter</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" 
                               id="new_password_confirmation" name="new_password_confirmation">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('profil.show') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-lilac">
                            <i class="bi bi-save me-2"></i>Update Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

