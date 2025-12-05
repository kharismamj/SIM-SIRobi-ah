@extends('layouts.app')

@section('title', 'Edit User - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-person-gear me-2"></i>Edit User
    </h2>
    <a href="{{ route('user.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit User</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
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
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 8 karakter</small>
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" 
                           id="password_confirmation" name="password_confirmation">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="Administrator" {{ old('role', $user->role) == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                        <option value="Kepala Madrasah" {{ old('role', $user->role) == 'Kepala Madrasah' ? 'selected' : '' }}>Kepala Madrasah</option>
                        <option value="Guru" {{ old('role', $user->role) == 'Guru' ? 'selected' : '' }}>Guru</option>
                        <option value="Wali Kelas" {{ old('role', $user->role) == 'Wali Kelas' ? 'selected' : '' }}>Wali Kelas</option>
                        <option value="Kesiswaan" {{ old('role', $user->role) == 'Kesiswaan' ? 'selected' : '' }}>Kesiswaan</option>
                        <option value="Kurikulum" {{ old('role', $user->role) == 'Kurikulum' ? 'selected' : '' }}>Kurikulum</option>
                        <option value="Sarpras" {{ old('role', $user->role) == 'Sarpras' ? 'selected' : '' }}>Sarpras</option>
                        <option value="Bendahara" {{ old('role', $user->role) == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                        <option value="Tenaga Kependidikan" {{ old('role', $user->role) == 'Tenaga Kependidikan' ? 'selected' : '' }}>Tenaga Kependidikan</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="guru_id" class="form-label">Guru Terkait</label>
                    <select class="form-select @error('guru_id') is-invalid @enderror" id="guru_id" name="guru_id">
                        <option value="">Pilih Guru (Opsional)</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ old('guru_id', $user->guru_id) == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }} - {{ $guru->nipy }}
                            </option>
                        @endforeach
                    </select>
                    @error('guru_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Pilih guru jika user terkait dengan data guru</small>
                </div>
            </div>
            <div class="mb-3">
                <label for="avatar" class="form-label">Foto Profil</label>
                @if($user->avatar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Foto Profil" class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                        <p class="text-muted small">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                       id="avatar" name="avatar" accept="image/*">
                <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB). Kosongkan jika tidak ingin mengubah foto.</small>
                @error('avatar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

