<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - SIRobi'ah</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mts.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --lilac-soft: #D8BFD8;
            --lilac-dark: #7A4988;
            --lilac-medium: #C8A2C8;
            --lilac-footer: #B48EAD;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .font-nunito {
            font-family: 'Nunito', sans-serif;
        }

        .bg-lilac-soft {
            background-color: var(--lilac-soft);
        }

        .bg-lilac-dark {
            background-color: var(--lilac-dark);
        }

        .bg-lilac-medium {
            background-color: var(--lilac-medium);
        }

        .bg-lilac-footer {
            background-color: var(--lilac-footer);
        }

        .text-lilac-dark {
            color: var(--lilac-dark);
        }

        .border-lilac {
            border-color: var(--lilac-soft);
        }

        .hover-lilac:hover {
            background-color: var(--lilac-dark);
        }

        .transition-smooth {
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Top Bar -->
    <div class="bg-lilac-dark text-white py-2">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center flex-wrap gap-2">
                <div class="text-sm font-medium">
                    <i class="bi bi-clock-fill mr-2"></i>
                    <span id="clock"></span>
                </div>
                <div class="flex items-center gap-4 text-sm flex-wrap">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-telephone-fill"></i>
                        <span>(0283) 351533</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="bi bi-envelope-fill"></i>
                        <span>mtsrobiah@gmail.com</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Bar -->
    <div class="bg-lilac-dark w-full h-2"></div>

    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('welcome') }}">
                        <img src="{{ asset('images/logo2.png') }}" alt="Logo MTs Robi'ah" class="h-24 w-auto object-contain">
                    </a>
                </div>

                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('welcome') }}" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth text-lg">Home</a>
                    <a href="{{ route('welcome') }}#berita" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth text-lg">Berita</a>
                    <a href="{{ route('login') }}" class="bg-lilac-dark text-white px-6 py-2 rounded-full hover-lilac transition-smooth text-lg font-medium">
                        Login
                    </a>
                </div>

                <button class="md:hidden text-lilac-dark text-2xl" id="mobileMenuBtn">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Berita Detail -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="mb-6">
                <a href="{{ route('welcome') }}#berita" class="text-lilac-dark hover:text-lilac-dark transition-smooth inline-flex items-center gap-2 mb-4">
                    <i class="bi bi-arrow-left"></i> Kembali ke Berita
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                @if($berita->gambar)
                <div class="h-64 bg-gradient-to-br from-lilac-soft to-white flex items-center justify-center overflow-hidden">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="h-64 bg-gradient-to-br from-lilac-soft to-white flex items-center justify-center">
                    <i class="bi bi-newspaper text-8xl text-lilac-dark opacity-50"></i>
                </div>
                @endif

                <div class="p-8">
                    <div class="mb-4">
                        <span class="text-sm text-gray-500">
                            <i class="bi bi-calendar3 mr-2"></i>{{ $berita->tanggal->format('d F Y') }}
                        </span>
                    </div>
                    
                    <h1 class="text-3xl md:text-4xl font-bold text-lilac-dark mb-6 font-nunito">
                        {{ $berita->judul }}
                    </h1>

                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        <p class="text-lg mb-4">
                            {{ $berita->ringkasan }}
                        </p>
                        <p class="text-base leading-7">
                            {{ $berita->isi }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-lilac-footer text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">SIRobi'ah</h3>
                    <p class="text-sm opacity-90">Madrasah Tsanawiyah Robi'ah – The Inspiring School of Tegal</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <p class="text-sm mb-2">
                        <i class="bi bi-geo-alt-fill mr-2"></i>
                        Jl. Blanak No. 16 RT 07 RW 02 Kelurahan Tegalsari,<br>
                        Kecamatan Tegal Barat, Kota Tegal
                    </p>
                    <p class="text-sm mb-2">
                        <i class="bi bi-envelope-fill mr-2"></i>
                        mtsrobiah@gmail.com
                    </p>
                    <p class="text-sm">
                        <i class="bi bi-telephone-fill mr-2"></i>
                        (0283) 351533
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('welcome') }}" class="hover:underline">Home</a></li>
                        <li><a href="{{ route('welcome') }}#profil" class="hover:underline">Profil Sekolah</a></li>
                        <li><a href="{{ route('welcome') }}#berita" class="hover:underline">Berita</a></li>
                        <li><a href="{{ route('welcome') }}#prestasi" class="hover:underline">Prestasi</a></li>
                        <li><a href="{{ route('welcome') }}#guru" class="hover:underline">Guru</a></li>
                        <li><a href="{{ route('login') }}" class="hover:underline">Login</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white border-opacity-20 pt-8 text-center text-sm">
                <p>© 2025 SIRobi'ah – All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <script>
        // Digital Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            const dayName = days[now.getDay()];
            const day = now.getDate();
            const month = months[now.getMonth()];
            const year = now.getFullYear();

            document.getElementById('clock').innerHTML = `
                ${dayName}, ${day} ${month} ${year} | ${hours}:${minutes}:${seconds} WIB
            `;
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>

</html>

