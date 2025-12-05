<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error | SIRobi'ah</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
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
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .error-container {
            text-align: center;
            padding: 2rem;
        }
        
        .error-code {
            font-size: 8rem;
            font-weight: 700;
            color: var(--lilac-400);
            line-height: 1;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .error-title {
            font-size: 2rem;
            font-weight: 600;
            color: var(--lilac-800);
            margin-bottom: 1rem;
        }
        
        .error-message {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 2rem;
        }
        
        .btn-lilac {
            background: var(--lilac-400);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-lilac:hover {
            background: var(--lilac-800);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(180, 142, 173, 0.3);
            color: white;
        }
        
        .error-icon {
            font-size: 6rem;
            color: var(--lilac-300);
            margin-bottom: 2rem;
            animation: shake 0.5s ease-in-out infinite;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="bi bi-exclamation-octagon"></i>
        </div>
        <div class="error-code">500</div>
        <h1 class="error-title">Kesalahan Server</h1>
        <p class="error-message">
            Maaf, terjadi kesalahan pada server. Tim kami telah diberitahu dan sedang memperbaikinya.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ url()->previous() ?? url('/') }}" class="btn btn-lilac">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            @auth
            <a href="{{ route('dashboard') }}" class="btn btn-lilac">
                <i class="bi bi-house me-2"></i>Ke Dashboard
            </a>
            @else
            <a href="{{ route('login') }}" class="btn btn-lilac">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </a>
            @endauth
        </div>
    </div>
</body>
</html>

