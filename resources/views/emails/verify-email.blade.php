<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - SIRobi'ah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #6B46C1;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #6B46C1;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Verifikasi Email - SIRobi'ah</h2>
    </div>
    <div class="content">
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        
        <p>Terima kasih telah mendaftar di SIRobi'ah. Untuk melanjutkan, silakan verifikasi email Anda dengan mengklik tombol di bawah ini:</p>
        
        <div style="text-align: center;">
            <a href="{{ route('verify.email', ['token' => $token, 'email' => $user->email]) }}" class="button">
                Verifikasi Email
            </a>
        </div>
        
        <p>Atau salin dan tempel link berikut di browser Anda:</p>
        <p style="word-break: break-all; background-color: #fff; padding: 10px; border-radius: 3px;">
            {{ route('verify.email', ['token' => $token, 'email' => $user->email]) }}
        </p>
        
        <p><strong>Catatan:</strong> Link verifikasi ini akan kedaluwarsa dalam 24 jam.</p>
        
        <p>Jika Anda tidak membuat akun ini, abaikan email ini.</p>
    </div>
    <div class="footer">
        <p>&copy; {{ date('Y') }} SIRobi'ah. All rights reserved.</p>
    </div>
</body>
</html>

