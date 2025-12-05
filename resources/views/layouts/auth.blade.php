<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi SIRobi\'ah')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mts.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-mts.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-mts.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --lilac-50: #F5E8F5;
            --lilac-100: #E8D5E8;
            --lilac-200: #D8BFD8;
            --lilac-300: #C8A2C8;
            --lilac-400: #B48EAD;
            --lilac-500: #B48EAD;
            --lilac-600: #B48EAD;
            --lilac-700: #B48EAD;
            --lilac-800: #9A6B9A;
            --lilac-900: #8A5B8A;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--lilac-50) 0%, #ffffff 100%);
            min-height: 100vh;
        }

        .btn-lilac {
            background: var(--lilac-400);
            border: none;
        }

        .btn-lilac:hover {
            background: var(--lilac-500);
            border: none;
            color: white;
        }

        .card-lilac {
            border: none;
            box-shadow: 0 10px 30px rgba(180, 142, 173, 0.15);
        }

        .card-lilac-header {
            background: linear-gradient(135deg, var(--lilac-400) 0%, var(--lilac-800) 100%);
            color: white;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .card-lilac-header h3 {
            color: white;
        }

        .card-lilac-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: var(--lilac-400);
            box-shadow: 0 0 0 0.2rem rgba(180, 142, 173, 0.25);
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }

        .btn-outline-danger {
            color: var(--lilac-400);
        }
    </style>

    @stack('styles')
</head>

<body>
    @yield('content')

    <!-- Global SweetAlert2 untuk Session Messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle success messages
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#B48EAD',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: true
                });
            @endif

            // Handle error messages
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#dc3545',
                    showConfirmButton: true
                });
            @endif

            // Handle validation errors
            @if($errors->any())
                let errorMessages = '';
                @foreach($errors->all() as $error)
                    errorMessages += '{{ $error }}\n';
                @endforeach
                
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: errorMessages.replace(/\n/g, '<br>'),
                    confirmButtonColor: '#dc3545',
                    showConfirmButton: true
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>

</html>