@extends('layouts.auth')

@section('title', 'Menunggu Persetujuan - SIRobi\'ah')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6">
            <div class="card card-lilac">
                <div class="card-lilac-header text-center py-4">
                    <div class="mb-0">
                        <img src="{{ asset('images/logo-robiah3.png') }}" alt="Logo SIRobi'ah" style="height: 100px; width: auto; object-fit: contain;">
                    </div>
                </div>
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="bi bi-clock-history" style="font-size: 4rem; color: var(--lilac-400);"></i>
                    </div>
                    
                    <h3 class="mb-3" style="color: var(--lilac-400);">Menunggu Persetujuan Administrator</h3>
                    
                    <div class="alert alert-info mb-4">
                        <p class="mb-2"><strong>Email Anda telah diverifikasi!</strong></p>
                        <p class="mb-0">Akun Anda sedang menunggu validasi dari administrator. Harap menunggu maksimal <strong>2 jam kerja</strong>.</p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <p class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Jika terjadi kendala atau melebihi waktu yang ditentukan, silakan hubungi administrator.</p>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('login') }}" class="btn btn-lilac">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Halaman Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

