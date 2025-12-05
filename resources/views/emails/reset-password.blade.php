<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SIRobi'ah</title>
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
            background: linear-gradient(135deg, #B48EAD 0%, #8A5B8A 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .button {
            display: inline-block;
            background: #B48EAD;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button:hover {
            background: #8A5B8A;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>SIRobi'ah</h2>
        <p>Sistem Informasi Manajemen</p>
    </div>
    <div class="content">
        <h3>Reset Password</h3>
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        <p>Anda telah meminta untuk mereset password akun Anda. Klik tombol di bawah ini untuk mereset password:</p>
        
        <div style="text-align: center;">
            <a href="{{ url('/reset-password/' . $token . '?email=' . urlencode($user->email)) }}" class="button">
                Reset Password
            </a>
        </div>
        
        <p>Atau salin dan tempel link berikut di browser Anda:</p>
        <p style="word-break: break-all; background: #fff; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
            {{ url('/reset-password/' . $token . '?email=' . urlencode($user->email)) }}
        </p>
        
        <p><strong>Catatan:</strong> Link ini hanya berlaku selama 60 menit. Jika Anda tidak meminta reset password, abaikan email ini.</p>
    </div>
    <div class="footer">
        <p>&copy; {{ date('Y') }} SIRobi'ah - Sistem Informasi Manajemen Madrasah Tsanawiyah Robi'ah</p>
        <p>Email ini dikirim secara otomatis, mohon jangan membalas email ini.</p>
    </div>
</body>
</html>

