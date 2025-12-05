@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Profil - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-person-circle me-2"></i>Profil Saya
    </h2>
    <a href="{{ route('profil.edit') }}" class="btn btn-lilac">
        <i class="bi bi-pencil me-2"></i>Edit Profil
    </a>
</div>


<div class="row">
    <div class="col-md-4">
        <div class="card card-lilac">
            <div class="card-body text-center">
                @if($user->avatar)
                    @if(str_starts_with($user->avatar, 'http'))
                        <img src="{{ $user->avatar }}" alt="Avatar" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <img src="{{ Storage::url($user->avatar) }}" alt="Avatar" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    @endif
                @else
                    <div class="bg-lilac rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                         style="width: 150px; height: 150px; background: var(--lilac-400);">
                        <i class="bi bi-person-circle" style="font-size: 120px; color: white;"></i>
                    </div>
                @endif
                <h4 class="mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-0">{{ $user->email }}</p>
                <span class="badge bg-info mt-2">{{ $user->role }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Profil</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama</th>
                        <td><strong>{{ $user->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>
                            <span class="badge bg-info">{{ $user->role }}</span>
                        </td>
                    </tr>
                    @if($user->guru)
                    <tr>
                        <th>NIPY</th>
                        <td>{{ $user->guru->nipy ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $user->guru->mapel ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>{{ $user->guru->no_hp ?? '-' }}</td>
                    </tr>
                    @endif
                    @if($user->google_id)
                    <tr>
                        <th>Login Method</th>
                        <td>
                            <span class="badge bg-success">
                                <i class="bi bi-google me-1"></i>Google Account
                            </span>
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <th>Terdaftar Sejak</th>
                        <td>{{ $user->created_at ? $user->created_at->format('d F Y') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

