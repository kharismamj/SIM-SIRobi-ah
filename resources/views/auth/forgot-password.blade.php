@extends('layouts.auth')

@section('title', 'Lupa Password - SIRobi\'ah')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">
            <div class="card card-lilac">
                <div class="card-lilac-header text-center py-4">
                    <div class="mb-0">
                        <img src="{{ asset('images/logo-robiah3.png') }}" alt="Logo SIRobi'ah" style="height: 100px; width: auto; object-fit: contain;">
                    </div>
                </div>
                <div class="card-body p-5">
                    <h4 class="text-center mb-4">Lupa Password</h4>
                    <p class="text-muted text-center mb-4">Masukkan email Anda untuk menerima link reset password.</p>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-lilac w-100 mb-3">
                            <i class="bi bi-envelope me-2"></i>Kirim Link Reset Password
                        </button>
                    </form>

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-decoration-none">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

