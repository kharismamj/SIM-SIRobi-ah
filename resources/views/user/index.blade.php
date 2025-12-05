@extends('layouts.app')

@section('title', 'Manajemen User - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-people-fill me-2"></i>Manajemen User
    </h2>
    <a href="{{ route('user.create') }}" class="btn btn-lilac">
        <i class="bi bi-plus-circle me-2"></i>Tambah User
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@php
    $pendingUsers = \App\Models\User::whereNotNull('email_verified_at')->where('is_approved', false)->count();
@endphp

@if($pendingUsers > 0)
    <div class="alert alert-info mb-4">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Ada {{ $pendingUsers }} user yang menunggu persetujuan.</strong> 
        Gunakan filter "Status: Menunggu Persetujuan" untuk melihatnya, atau scroll ke bawah untuk melihat semua user.
    </div>
@endif


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">
            <i class="bi bi-funnel me-2"></i>Filter Pencarian
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('user.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       value="{{ request('nama') }}" placeholder="Cari nama...">
            </div>
            <div class="col-md-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" 
                       value="{{ request('email') }}" placeholder="Cari email...">
            </div>
            <div class="col-md-2">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="">Semua Role</option>
                    <option value="Administrator" {{ request('role') == 'Administrator' ? 'selected' : '' }}>Administrator</option>
                    <option value="Kepala Madrasah" {{ request('role') == 'Kepala Madrasah' ? 'selected' : '' }}>Kepala Madrasah</option>
                    <option value="Guru" {{ request('role') == 'Guru' ? 'selected' : '' }}>Guru</option>
                    <option value="Wali Kelas" {{ request('role') == 'Wali Kelas' ? 'selected' : '' }}>Wali Kelas</option>
                    <option value="Kesiswaan" {{ request('role') == 'Kesiswaan' ? 'selected' : '' }}>Kesiswaan</option>
                    <option value="Kurikulum" {{ request('role') == 'Kurikulum' ? 'selected' : '' }}>Kurikulum</option>
                    <option value="Sarpras" {{ request('role') == 'Sarpras' ? 'selected' : '' }}>Sarpras</option>
                    <option value="Bendahara" {{ request('role') == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                    <option value="Tenaga Kependidikan" {{ request('role') == 'Tenaga Kependidikan' ? 'selected' : '' }}>Tenaga Kependidikan</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="unverified" {{ request('status') == 'unverified' ? 'selected' : '' }}>Belum Terverifikasi</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary">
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
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Guru Terkait</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-{{ $user->role == 'Administrator' ? 'danger' : ($user->role == 'Kepala Madrasah' ? 'warning' : 'info') }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="badge bg-success" title="Email Terverifikasi">
                                        <i class="bi bi-check-circle me-1"></i>Email Terverifikasi
                                    </span>
                                @else
                                    <span class="badge bg-warning" title="Email Belum Terverifikasi">
                                        <i class="bi bi-exclamation-circle me-1"></i>Belum Terverifikasi
                                    </span>
                                @endif
                                <br>
                                @if($user->is_approved)
                                    <span class="badge bg-success mt-1" title="Disetujui">
                                        <i class="bi bi-check-circle me-1"></i>Disetujui
                                    </span>
                                @else
                                    <span class="badge bg-danger mt-1" title="Menunggu Persetujuan">
                                        <i class="bi bi-clock me-1"></i>Menunggu Persetujuan
                                    </span>
                                @endif
                            </td>
                            <td>{{ $user->guru ? $user->guru->nama : '-' }}</td>
                            <td>{{ $user->created_at->format('d F Y') }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('user.show', $user->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($user->id !== Auth::id())
                                        {{-- Tombol Setujui - muncul jika email sudah terverifikasi tapi belum disetujui --}}
                                        @if($user->email_verified_at && !$user->is_approved)
                                            <form action="{{ route('user.approve', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menyetujui user ini? User akan dapat login setelah disetujui.')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success" title="Setujui User">
                                                    <i class="bi bi-check-circle me-1"></i>Setujui
                                                </button>
                                            </form>
                                        @endif
                                        
                                        {{-- Tombol Tolak - muncul jika sudah disetujui (untuk membatalkan persetujuan) --}}
                                        @if($user->is_approved && $user->email_verified_at)
                                            <form action="{{ route('user.reject', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menolak/membatalkan persetujuan user ini? User tidak akan bisa login setelah ditolak.')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-warning" title="Tolak/Batalkan Persetujuan">
                                                    <i class="bi bi-x-circle me-1"></i>Tolak
                                                </button>
                                            </form>
                                        @endif
                                        
                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Data Kosong</strong> - Belum ada data user.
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

