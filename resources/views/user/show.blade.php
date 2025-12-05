@extends('layouts.app')

@section('title', 'Detail User - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-person-circle me-2"></i>Detail User
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Informasi User</h5>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="200">Nama</th>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <th>Role</th>
                <td>
                    <span class="badge bg-{{ $user->role == 'Administrator' ? 'danger' : ($user->role == 'Kepala Madrasah' ? 'warning' : 'info') }}">
                        {{ $user->role }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Guru Terkait</th>
                <td>{{ $user->guru ? $user->guru->nama . ' (' . $user->guru->nipy . ')' : '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Dibuat</th>
                <td>{{ $user->created_at->format('d F Y H:i:s') }}</td>
            </tr>
            <tr>
                <th>Terakhir Diupdate</th>
                <td>{{ $user->updated_at->format('d F Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection

