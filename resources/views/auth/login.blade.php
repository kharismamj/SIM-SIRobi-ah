@extends('layouts.auth')

@section('title', 'Login - SIRobi\'ah')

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

                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if(session('error'))
                                <div class="alert alert-danger mt-2 mb-0">
                                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" required>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">
                                    Ingat saya
                                </label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: var(--lilac-400);">
                                Lupa password?
                            </a>
                        </div>

                        <button type="submit" class="btn btn-lilac w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </form>

                    <div class="text-center">
                        <p class="text-muted mb-2" style="font-size: 0.9rem;">Belum memiliki akun? Daftar/Login menggunakan Akun Google.</p>
                        <a href="{{ route('google.login') }}" class="btn btn-outline-danger w-100">
                            <i class="bi bi-google me-2"></i>Login dengan Google
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Load saved email from localStorage (only email, not password for security)
    document.addEventListener('DOMContentLoaded', function() {
        const savedEmail = localStorage.getItem('remember_email');
        const rememberCheckbox = document.getElementById('remember');
        const emailInput = document.getElementById('email');
        
        if (savedEmail) {
            emailInput.value = savedEmail;
            rememberCheckbox.checked = true;
        }
    });

    // Save email to localStorage when form is submitted with "Remember Me" checked
    // Note: Password is NOT saved for security reasons
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const rememberCheckbox = document.getElementById('remember');
        const emailInput = document.getElementById('email');
        
        if (rememberCheckbox.checked && emailInput.value) {
            localStorage.setItem('remember_email', emailInput.value);
        } else {
            localStorage.removeItem('remember_email');
        }
    });
</script>
@endsection