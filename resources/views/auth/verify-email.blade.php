@extends('layouts.auth')

@section('title', 'Verifikasi Email - SIRobi\'ah')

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
                        <i class="bi bi-envelope-check" style="font-size: 4rem; color: var(--lilac-400);"></i>
                    </div>
                    
                    <h3 class="mb-3" style="color: var(--lilac-400);">Verifikasi Email Anda</h3>
                    
                    <div class="alert alert-warning mb-4">
                        <p class="mb-2"><strong>Email Anda belum diverifikasi!</strong></p>
                        <p class="mb-0">Silakan <strong>buka email Anda</strong> dan klik link verifikasi yang telah kami kirimkan untuk mengaktifkan akun Anda.</p>
                    </div>
                    
                    <div class="alert alert-info">
                        <p class="mb-2"><strong>Langkah-langkah verifikasi:</strong></p>
                        <ol class="text-start mb-0" style="display: inline-block;">
                            <li>Buka inbox email Anda (cek juga folder <strong>Spam</strong> atau <strong>Promosi</strong>)</li>
                            <li>Cari email dari <strong>SIRobi'ah</strong> dengan subjek "Verifikasi Email"</li>
                            <li>Klik tombol <strong>"Verifikasi Email"</strong> di dalam email</li>
                            <li>Setelah verifikasi, akun Anda akan menunggu persetujuan administrator</li>
                        </ol>
                    </div>
                    
                    @if(session('email'))
                        <div class="alert alert-success">
                            <p class="mb-0">Email verifikasi telah dikirim ke: <strong>{{ session('email') }}</strong></p>
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        @if(session('email'))
                            <form action="{{ route('resend.verification') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="email" value="{{ session('email') }}">
                                <button type="submit" class="btn btn-lilac me-2">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Kirim Ulang Email Verifikasi
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('login') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Halaman Login
                        </a>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif
                    
                    @if(session('info'))
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                        </div>
                    @endif
                    
                    @if($errors->has('email'))
                        <div class="alert alert-danger mt-3">
                            <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first('email') }}
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        <p class="text-muted small mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Jika Anda tidak menerima email dalam beberapa menit, silakan cek folder <strong>Spam</strong> atau hubungi administrator.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

