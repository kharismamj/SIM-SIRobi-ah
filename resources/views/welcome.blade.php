<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIRobi'ah - Madrasah Tsanawiyah Robi'ah</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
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

        .gradient-lilac {
            background: linear-gradient(180deg, var(--lilac-soft) 0%, #FFFFFF 100%);
        }

        .shadow-lilac {
            box-shadow: 0 4px 20px rgba(122, 73, 136, 0.15);
        }

        .shadow-white {
            box-shadow: 0 4px 20px rgba(255, 255, 255, 0.3);
        }

        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .transition-smooth {
            transition: all 0.3s ease;
        }

        .floating-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            background-color: #25D366;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .floating-btn:hover {
            background-color: #20BA5A;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.5);
        }

        .floating-btn i {
            font-size: 20px;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 10px 0;
            min-width: 200px;
            z-index: 1000;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 20px;
            color: var(--lilac-dark);
            text-decoration: none;
            transition: all 0.2s;
        }

        .dropdown-menu a:hover {
            background-color: var(--lilac-soft);
            color: var(--lilac-dark);
        }

        .news-card {
            transition: all 0.3s ease;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(122, 73, 136, 0.2);
        }

        .teacher-card {
            transition: all 0.3s ease;
        }

        .teacher-card:hover {
            transform: scale(1.05);
        }

        .achievement-card {
            transition: all 0.3s ease;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(122, 73, 136, 0.1);
        }

        .achievement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(122, 73, 136, 0.2);
        }

        /* Banner Carousel */
        .banner-carousel {
            position: relative;
            height: 700px;
            overflow: hidden;
        }

        .banner-slides-container {
            display: flex;
            height: 100%;
            transition: transform 1.5s ease-in-out;
            will-change: transform;
        }

        .banner-slide {
            min-width: 100%;
            width: 100%;
            height: 100%;
            flex-shrink: 0;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
        }

        .banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .banner-slide-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 80px 60px;
            color: white;
            z-index: 2;
        }

        .banner-slide-content h2 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            line-height: 1.3;
            max-width: 80%;
            text-align: center;
        }

        .banner-slide-content p {
            font-size: 1.2rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
            line-height: 1.8;
            margin-bottom: 2.5rem;
            max-width: 80%;
            text-align: center;
        }

        @media (max-width: 768px) {
            .banner-carousel {
                height: 500px;
            }

            .banner-overlay {
                width: 100%;
            }

            .banner-slide-content {
                width: 100%;
                padding: 40px 30px;
                align-items: center;
                text-align: center;
            }

            .banner-slide-content h2 {
                font-size: 1.8rem;
                max-width: 100%;
                text-align: center;
            }

            .banner-slide-content p {
                font-size: 1rem;
                max-width: 100%;
                text-align: center;
            }

            .floating-btn span {
                display: none;
            }

            .floating-btn {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                padding: 0;
                justify-content: center;
            }
        }

        .banner-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #FF6B35;
            color: white;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            width: fit-content;
        }

        .banner-cta-btn:hover {
            background: #E55A2B;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.4);
        }

        .banner-controls {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 3;
        }

        .banner-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s;
        }

        .banner-dot.active {
            background: white;
            width: 30px;
            border-radius: 6px;
        }

        .banner-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.3);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            z-index: 3;
            transition: all 0.3s;
        }

        .banner-nav:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .banner-nav.prev {
            left: 20px;
        }

        .banner-nav.next {
            right: 20px;
        }

        /* WhatsApp Popup */
        .whatsapp-popup {
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            z-index: 999;
            max-width: 300px;
            display: none;
            animation: slideUp 0.3s ease;
        }

        .whatsapp-popup.show {
            display: block;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .whatsapp-popup-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .whatsapp-popup-header h4 {
            color: var(--lilac-dark);
            margin: 0;
            font-size: 18px;
        }

        .whatsapp-popup-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .whatsapp-popup-body {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .whatsapp-popup-footer {
            display: flex;
            gap: 10px;
        }

        .whatsapp-btn {
            flex: 1;
            background: #25D366;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
        }

        .whatsapp-btn:hover {
            background: #20BA5A;
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: white;
            z-index: 2000;
            padding: 20px;
            overflow-y: auto;
        }

        .mobile-menu.show {
            display: block;
        }

        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .mobile-menu-close {
            background: none;
            border: none;
            font-size: 32px;
            color: var(--lilac-dark);
            cursor: pointer;
        }

        .mobile-menu-item {
            display: block;
            padding: 15px;
            color: var(--lilac-dark);
            text-decoration: none;
            border-bottom: 1px solid #eee;
            font-weight: 500;
        }

        .mobile-menu-item:hover {
            background: var(--lilac-soft);
        }
    </style>
</head>

<body class="bg-white">
    <!-- Top Bar -->
    <div class="bg-lilac-dark text-white py-2">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center flex-wrap gap-2">
                <div id="clock" class="text-sm font-medium"></div>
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
    <nav id="mainNavbar" class="bg-white shadow-md sticky top-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-4">
            <div id="navbarContent" class="flex justify-between items-center py-4 transition-all duration-300">
                <div class="flex items-center gap-3">
                    <img id="navbarLogo" src="{{ asset('images/logo2.png') }}" alt="Logo MTs Robi'ah" class="h-16 w-auto object-contain transition-all duration-300">
                </div>

                <div class="hidden md:flex items-center gap-6">
                    <a href="#home" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth navbar-link text-base">Home</a>

                    <div class="dropdown relative">
                        <a href="#profil" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth cursor-pointer navbar-link text-base">Profil Sekolah <i class="bi bi-chevron-down text-xs"></i></a>
                        <div class="dropdown-menu">
                            <a href="#sejarah">Sejarah</a>
                            <a href="#visi-misi">Visi & Misi</a>
                            <a href="#struktur">Struktur Organisasi</a>
                        </div>
                    </div>

                    <a href="#berita" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth navbar-link text-base">Berita</a>
                    <a href="#guru" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth navbar-link text-base">Guru</a>
                    <a href="#prestasi" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth navbar-link text-base">Prestasi</a>
                    <a href="{{ route('pendaftaran.create') }}" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth navbar-link text-base">Pendaftaran Online</a>

                    <a href="{{ route('login') }}" class="bg-lilac-dark text-white px-5 py-1.5 rounded-full hover-lilac transition-smooth navbar-link text-base font-medium">
                        Login
                    </a>
                </div>

                <button class="md:hidden text-lilac-dark text-2xl" id="mobileMenuBtn">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <h3 class="text-lilac-dark font-bold">Menu</h3>
            <button class="mobile-menu-close" id="mobileMenuClose">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <a href="#home" class="mobile-menu-item">Home</a>
        <a href="#profil" class="mobile-menu-item">Profil Sekolah</a>
        <a href="#berita" class="mobile-menu-item">Berita</a>
        <a href="#guru" class="mobile-menu-item">Guru</a>
        <a href="#prestasi" class="mobile-menu-item">Prestasi</a>
        <a href="{{ route('pendaftaran.create') }}" class="mobile-menu-item">Pendaftaran Online</a>
        <a href="{{ route('login') }}" class="mobile-menu-item">Login</a>
    </div>

    <!-- Banner Carousel -->
    <section id="home" class="banner-carousel">
        <div class="banner-slides-container" id="bannerSlidesContainer">
            <div class="banner-slide" style="background-image: url('{{ asset('images/banner1.jpg') }}'); background-size: cover; background-position: center;">
                <div class="banner-overlay"></div>
                <div class="banner-slide-content">
                    <h2 class="font-nunito">PROFIL MADRASAH TSANAWIYAH ROBI'AH</h2>
                    <p>Madrasah Tsanawiyah Robi'ah adalah sekolah berbasis pondok pesantren yang mengintegrasikan pendidikan formal dengan nilai-nilai pesantren. Kami berkomitmen mencetak generasi Qur'ani yang berakhlaq mulia, berprestasi, dan siap menghadapi tantangan zaman.</p>
                    <a href="#profil" class="banner-cta-btn">
                        Selengkapnya
                        <i class="bi bi-arrow-down"></i>
                    </a>
                </div>
            </div>
            <div class="banner-slide" style="background-image: url('{{ asset('images/banner2.jpg') }}'); background-size: cover; background-position: center;">
                <div class="banner-overlay"></div>
                <div class="banner-slide-content">
                    <h2 class="font-nunito">PONDOK PESANTREN AL-QUR'AN ROBI'AH</h2>
                    <p>Pesantren yang tumbuh dan berkembang di masyarakat dengan kekhasannya telah berkontribusi penting dalam mewujudkan Islam yang rahmatan lil'alamin dengan melahirkan insan beriman yang berkarakter.</p>
                    <a href="#profil" class="banner-cta-btn">
                        Selengkapnya
                        <i class="bi bi-arrow-down"></i>
                    </a>
                </div>
            </div>
            <div class="banner-slide" style="background-image: url('{{ asset('images/banner3.jpg') }}'); background-size: cover; background-position: center;">
                <div class="banner-overlay"></div>
                <div class="banner-slide-content">
                    <h2 class="font-nunito">AYO MONDOK PESANTRENKU KEREN</h2>
                    <p>Bergabunglah bersama kami di Pondok Pesantren Al-Qur'an Robi'ah! Dapatkan pendidikan terbaik yang mengintegrasikan ilmu agama dan ilmu umum, dengan lingkungan yang nyaman, asrama yang modern, dan program unggulan Tahfidz, Kitab Kuning, dan SamilQu.</p>
                    <a href="{{ route('pendaftaran.create') }}" class="banner-cta-btn">
                        Daftar Sekarang
                        <i class="bi bi-arrow-down"></i>
                    </a>
                </div>
            </div>
        </div>
        <button class="banner-nav prev" onclick="changeSlide(-1)">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="banner-nav next" onclick="changeSlide(1)">
            <i class="bi bi-chevron-right"></i>
        </button>
        <div class="banner-controls">
            <span class="banner-dot active" onclick="goToSlide(0)"></span>
            <span class="banner-dot" onclick="goToSlide(1)"></span>
            <span class="banner-dot" onclick="goToSlide(2)"></span>
        </div>
    </section>

    <!-- Profil Sekolah -->
    <section id="profil" class="py-16 bg-gradient-to-b from-gray-50 to-white">
        <!-- Sejarah & Visi Misi Side by Side -->
        <div class="mb-16 scroll-mt-20">
            <div class="grid lg:grid-cols-2 gap-8 w-full px-4 lg:px-8">
                <!-- Sejarah - Kiri -->
                <div id="sejarah" class="scroll-mt-20">
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-lilac-dark to-lilac-medium mb-4 shadow-lg">
                            <i class="bi bi-book text-3xl text-lilac-dark"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-lilac-dark mb-3 font-nunito">Sejarah</h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-transparent via-lilac-dark to-transparent mx-auto"></div>
                    </div>
                    <div class="relative">
                        <!-- Decorative elements -->
                        <div class="absolute -top-4 -left-4 w-20 h-20 bg-lilac-soft rounded-full opacity-20 blur-2xl"></div>
                        <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-lilac-medium rounded-full opacity-20 blur-2xl"></div>
                        
                        <div class="relative bg-white rounded-3xl shadow-xl p-6 md:p-8 border-t-4 border-lilac-dark overflow-hidden" style="min-height: 600px;">
                            <!-- Background pattern -->
                            <div class="absolute top-0 right-0 w-48 h-48 opacity-5">
                                <i class="bi bi-mortarboard-fill text-7xl text-lilac-dark"></i>
                            </div>
                            
                            <div class="relative">
                                @if(isset($profilSekolah) && $profilSekolah->sejarah)
                                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                                        @php
                                            $paragraphs = explode("\n\n", $profilSekolah->sejarah);
                                        @endphp
                                        @foreach($paragraphs as $index => $paragraph)
                                            <div class="mb-4 {{ $index > 0 ? 'pl-4 border-l-4 border-lilac-soft' : '' }}">
                                                <p class="text-justify text-sm md:text-base leading-7 {{ $index === 0 ? 'text-lg font-semibold text-lilac-dark mb-3' : '' }}">
                                                    {!! nl2br(e(trim($paragraph))) !!}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                                        <div class="mb-4">
                                            <p class="text-justify text-lg font-semibold text-lilac-dark mb-3 leading-7">
                                                Pondok Pesantren Al-Qur'an Robi'ah adalah sebuah lembaga pendidikan yang berada di bawah naungan Yayasan Robi'ah. Sebagai pondok pesantren yang relatif muda, Ponpes Al-Qur'an Robi'ah didirikan atas kerjasama antara seorang Wakif dengan praktisi pendidikan, tokoh masyarakat, ulama, umaro, serta melibatkan partisipasi masyarakat sekitar dengan beragam keahlian. Inspirasi didirikannya pondok pesantren ini berasal dari seorang Wakif yang sangat mencintai generasi muda Qur'ani. Cita-cita mereka adalah untuk menciptakan generasi Islam yang hafal Al-Qur'an, memahami maknanya, dan mengamalkan nilai-nilainya dalam kehidupan sehari-hari.
                                            </p>
                                        </div>
                                        
                                        <div class="mb-4 pl-4 border-l-4 border-lilac-soft">
                                            <p class="text-justify text-sm md:text-base leading-7">
                                                Pondok Pesantren Al-Qur'an Robi'ah diberi nama "Robi'ah" sebagai penghormatan kepada almarhum Hj. Robi'ah, Ibunda dari Drs H. Bahroji MM, yang telah mengabdikan dirinya dalam mendidik anak-anaknya menjadi manusia yang mencintai agama Islam. Pondok pesantren ini terletak di Jalan Blanak No. 16 Tegalsari, Kecamatan Tegal Barat, Kota Tegal. Lokasinya sangat strategis di tengah kota, sehingga mudah dijangkau dari berbagai arah.
                                            </p>
                                        </div>
                                        
                                        <div class="mb-4 pl-4 border-l-4 border-lilac-soft">
                                            <p class="text-justify text-sm md:text-base leading-7">
                                                Dengan luas lahan sekitar 2 hektar, Pondok Pesantren Al-Qur'an Robi'ah memiliki potensi yang besar untuk menjadi salah satu pesantren unggulan di wilayah Jawa Tengah bagian barat. Mereka bertekad terus mengembangkan inovasi, meningkatkan tampilan, dan mengoptimalkan input dan output dalam rangka mencetak generasi Qur'ani yang berkualitas. Selain menjawab kebutuhan masyarakat akan pendidikan Al-Qur'an, pondok pesantren ini juga berkomitmen meningkatkan mutu dan kualitas lulusannya. Untuk mewujudkan cita-cita luhur ini, pondok pesantren terus melakukan penataan internal organisasi guna mencapai status sebagai Pesantren Tahfidhul Qur'an, menjadi harapan bersama.
                                            </p>
                                        </div>
                                        
                                        <div class="mb-4 pl-4 border-l-4 border-lilac-soft">
                                            <p class="text-justify text-sm md:text-base leading-7">
                                                Pondok Pesantren Robi'ah memiliki misi besar untuk mencetak santri handal yang berdaya saing, sekaligus tetap menghargai kearifan budaya lokal dan mampu bersaing dalam skala global. Dalam usahanya untuk terus berkembang, Pondok Pesantren Robi'ah selalu berbenah dan berupaya memberikan yang terbaik bagi pendidikannya.
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Visi & Misi - Kanan -->
                <div id="visi-misi" class="scroll-mt-20">
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-lilac-dark to-lilac-medium mb-4 shadow-lg">
                            <i class="bi bi-bullseye text-3xl text-lilac-dark"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-lilac-dark mb-3 font-nunito">Visi & Misi</h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-transparent via-lilac-dark to-transparent mx-auto"></div>
                    </div>
                    <div class="space-y-6" style="min-height: 600px;">
                        <!-- Visi -->
                        <div class="bg-gradient-to-br from-lilac-soft to-white rounded-2xl shadow-md p-6 md:p-8">
                            <h3 class="text-xl font-bold text-lilac-dark mb-4 font-nunito">Visi Madrasah</h3>
                            @if(isset($profilSekolah) && $profilSekolah->visi)
                                <p class="text-gray-700 leading-relaxed italic text-sm md:text-base">
                                    "{{ $profilSekolah->visi }}"
                                </p>
                            @else
                                <p class="text-gray-700 leading-relaxed italic text-sm md:text-base">
                                    "Terwujudnya Peserta Didik Yang Berakhlaq Qur'ani, Amali dan Tinggi Prestasi"
                                </p>
                            @endif
                        </div>

                        <!-- Misi -->
                        <div class="bg-gradient-to-br from-lilac-soft to-white rounded-2xl shadow-md p-6 md:p-8">
                            <h3 class="text-xl font-bold text-lilac-dark mb-4 font-nunito">Misi Madrasah</h3>
                            @if(isset($profilSekolah) && $profilSekolah->misi)
                                <div class="text-gray-700 leading-relaxed text-sm md:text-base">
                                    {!! nl2br(e($profilSekolah->misi)) !!}
                                </div>
                            @else
                                <ul class="text-gray-700 leading-relaxed space-y-2 list-disc list-inside text-sm md:text-base">
                                    <li>Menanamkan nilai-nilai Islam melalui Tahsin (bacaan yang baik dan benar), Tafhim (Pemahaman), Tahfidz (Menghapal) dan Tathbik (Penerapan) Al-Quran dan as-Sunnah dalam semua aspek kehidupan.</li>
                                    <li>Menanamkan jiwa Patriot, leadership, teamwork, kemandirian, peka, visioner dan berwawasan luas.</li>
                                    <li>Menanamkan penguasaan Ilmu bahasa asing (Arab dan Inggris), Pengetahuan umum dan Teknologi serta mampu mengembangkan diri.</li>
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Program -->
        <div id="program" class="mb-16 scroll-mt-20 bg-white py-16">
            <div class="w-full px-4 lg:px-8">
                <div class="text-center mb-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-lilac-dark to-lilac-medium mb-4 shadow-lg">
                        <i class="bi bi-bookmark-star text-4xl text-lilac-dark"></i>
                    </div>
                    <h2 class="text-4xl font-bold text-lilac-dark mb-3 font-nunito">Program Madrasah Tsanawiyah Robi'ah</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-transparent via-lilac-dark to-transparent mx-auto"></div>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    @forelse($programs ?? [] as $program)
                        <div class="bg-gradient-to-br from-lilac-soft to-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300">
                            <div class="w-16 h-16 bg-lilac-dark rounded-full flex items-center justify-center mb-6 mx-auto">
                                @if($program->icon)
                                    <i class="{{ $program->icon }} text-3xl text-white"></i>
                                @else
                                    <i class="bi bi-bookmark-star text-3xl text-white"></i>
                                @endif
                            </div>
                            <h3 class="text-2xl font-bold text-lilac-dark mb-4 text-center font-nunito">{{ $program->nama }}</h3>
                            <p class="text-gray-700 text-center leading-relaxed">
                                {{ $program->deskripsi }}
                            </p>
                        </div>
                    @empty
                        <!-- Default Program jika belum ada data -->
                        <div class="bg-gradient-to-br from-lilac-soft to-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300">
                            <div class="w-16 h-16 bg-lilac-dark rounded-full flex items-center justify-center mb-6 mx-auto">
                                <i class="bi bi-book text-3xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-lilac-dark mb-4 text-center font-nunito">Program Tahfidz</h3>
                            <p class="text-gray-700 text-center leading-relaxed">
                                Program menghafal Al-Qur'an dengan metode yang sistematis dan terstruktur untuk membentuk generasi hafidz yang berkualitas.
                            </p>
                        </div>

                        <div class="bg-gradient-to-br from-lilac-soft to-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300">
                            <div class="w-16 h-16 bg-lilac-dark rounded-full flex items-center justify-center mb-6 mx-auto">
                                <i class="bi bi-journal-text text-3xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-lilac-dark mb-4 text-center font-nunito">Program Kitab Kuning</h3>
                            <p class="text-gray-700 text-center leading-relaxed">
                                Pembelajaran kitab-kitab klasik Islam (kitab kuning) untuk memperdalam pemahaman agama dan keilmuan Islam tradisional.
                            </p>
                        </div>

                        <div class="bg-gradient-to-br from-lilac-soft to-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300">
                            <div class="w-16 h-16 bg-lilac-dark rounded-full flex items-center justify-center mb-6 mx-auto">
                                <i class="bi bi-mortarboard-fill text-3xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-lilac-dark mb-4 text-center font-nunito">SamilQu</h3>
                            <p class="text-gray-700 text-center leading-relaxed">
                                Sekolah berbasis pondok pesantren yang mengintegrasikan pendidikan formal dengan nilai-nilai pesantren untuk membentuk karakter santri yang unggul.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Struktur Organisasi -->
        <div id="struktur" class="container mx-auto px-4 mb-16 scroll-mt-20">
            <h2 class="text-3xl font-bold text-lilac-dark text-center mb-8 font-nunito">Struktur Organisasi</h2>
            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-2xl shadow-md p-8">
                    @if(isset($profilSekolah) && $profilSekolah->struktur_organisasi)
                        <div class="text-center">
                            <img src="{{ asset('storage/' . $profilSekolah->struktur_organisasi) }}" 
                                 alt="Struktur Organisasi" 
                                 class="mx-auto max-w-full h-auto rounded-lg shadow-md">
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="bi bi-diagram-3 text-6xl text-lilac-dark opacity-50 mb-4"></i>
                            <p class="text-gray-500">Struktur organisasi belum diunggah</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Berita Sekolah -->
    <section id="berita" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-lilac-dark text-center mb-12 font-nunito">Berita Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($berita as $item)
                <div class="news-card bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="h-48 bg-gradient-to-br from-lilac-soft to-white flex items-center justify-center overflow-hidden">
                        @if($item->gambar)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                        @else
                            <i class="bi bi-newspaper text-6xl text-lilac-dark opacity-50"></i>
                        @endif
                    </div>
                    <div class="p-5">
                        <p class="text-sm text-gray-500 mb-2">{{ $item->tanggal->format('d F Y') }}</p>
                        <h3 class="text-lg font-semibold text-lilac-dark mb-2">{{ $item->judul }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ $item->ringkasan }}</p>
                        <a href="{{ route('berita.public.show', $item->id) }}" class="text-lilac-dark font-medium hover:text-lilac-dark transition-smooth inline-flex items-center gap-2">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Daftar Guru -->
    <section id="guru" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-lilac-dark text-center mb-12 font-nunito">Daftar Guru dan Tenaga Kependidikan</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @forelse($gurus as $guru)
                <div class="teacher-card text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-gradient-to-br from-lilac-soft to-white border-4 border-lilac-soft shadow-white flex items-center justify-center overflow-hidden">
                        @if($guru->foto)
                            <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}" class="w-full h-full object-cover">
                        @else
                            <i class="bi bi-person-circle text-6xl text-lilac-dark"></i>
                        @endif
                    </div>
                    <h3 class="font-semibold text-lilac-dark mb-1">{{ $guru->nama }}</h3>
                    <p class="text-sm text-gray-600">
                        {{ $guru->status ? 'Status: ' . $guru->status : 'Tenaga Pendidik' }}
                    </p>
                </div>
                @empty
                <div class="col-span-full text-center text-gray-500">
                    <p>Tidak ada data guru tersedia</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Prestasi -->
    <section id="prestasi" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-lilac-dark text-center mb-12 font-nunito">Prestasi Sekolah Tahun {{ date('Y') }}</h2>
            @if($prestasi->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($prestasi as $item)
                <div class="achievement-card">
                    <div class="flex items-start gap-4">
                        @if($item->foto)
                        <div class="w-16 h-16 rounded-full overflow-hidden flex-shrink-0">
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Prestasi" class="w-full h-full object-cover">
                        </div>
                        @else
                        <div class="w-16 h-16 bg-gradient-to-br from-lilac-soft to-white rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-trophy-fill text-3xl text-lilac-dark"></i>
                        </div>
                        @endif
                        <div class="flex-1">
                            <span class="inline-block bg-lilac-soft text-lilac-dark text-xs px-2 py-1 rounded-full mb-2">{{ $item->jenis_prestasi }}</span>
                            <h3 class="font-semibold text-lilac-dark mb-2">{{ $item->nama_prestasi }}</h3>
                            <p class="text-sm text-gray-600 mb-1">
                                <span class="font-semibold">{{ $item->siswa->nama }}</span>
                                @if($item->juara)
                                    | <span class="text-lilac-dark">{{ $item->juara }}</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $item->tingkat }} | {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <i class="bi bi-trophy text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 text-lg">Belum ada prestasi untuk tahun {{ date('Y') }}</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Google Maps -->
    <section class="w-full h-96 mb-0">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.938013274073!2d109.1233505!3d-6.85324!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fb7fd3e561617%3A0xfc972b023111fa59!2sMTs%20Robi'ah%20(Ponpes%20Robi'ah)%20Kota%20Tegal!5e0!3m2!1sid!2sid!4v1700650000000!5m2!1sid!2sid" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
            class="w-full h-full">
        </iframe>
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
                        <li><a href="#home" class="hover:underline">Home</a></li>
                        <li><a href="#profil" class="hover:underline">Profil Sekolah</a></li>
                        <li><a href="#berita" class="hover:underline">Berita</a></li>
                        <li><a href="#prestasi" class="hover:underline">Prestasi</a></li>
                        <li><a href="#guru" class="hover:underline">Guru</a></li>
                        <li><a href="{{ route('login') }}" class="hover:underline">Login</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white border-opacity-20 pt-8 text-center text-sm">
                <p>© 2025 SIRobi'ah – All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/62882008645048?text=Halo,%20saya%20ingin%20bertanya%20tentang%20SIRobi'ah" target="_blank" class="floating-btn" id="whatsappBtn">
        <i class="bi bi-whatsapp"></i>
        <span>Chat Via Whatsapp</span>
    </a>

    <!-- WhatsApp Popup -->
    <div class="whatsapp-popup" id="whatsappPopup">
        <div class="whatsapp-popup-header">
            <h4>Butuh Bantuan?</h4>
            <button class="whatsapp-popup-close" onclick="closeWhatsAppPopup()">
                <i class="bi bi-x"></i>
            </button>
        </div>
        <div class="whatsapp-popup-body">
            Hubungi kami melalui WhatsApp untuk informasi lebih lanjut tentang SIRobi'ah
        </div>
        <div class="whatsapp-popup-footer">
            <a href="https://wa.me/62882008645048?text=Halo,%20saya%20ingin%20bertanya%20tentang%20SIRobi'ah" target="_blank" class="whatsapp-btn">
                <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
            </a>
        </div>
    </div>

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
                <i class="bi bi-clock-fill mr-2"></i>
                ${dayName}, ${day} ${month} ${year} | ${hours}:${minutes}:${seconds} WIB
            `;
        }

        setInterval(updateClock, 1000);
        updateClock();

        // Banner Carousel
        let currentSlide = 0;
        let carouselInitialized = false;
        
        function initCarousel() {
            if (carouselInitialized) return;
            
            const slidesContainer = document.getElementById('bannerSlidesContainer');
            const slides = document.querySelectorAll('.banner-slide');
            const dots = document.querySelectorAll('.banner-dot');
            const totalSlides = slides.length;
            
            if (!slidesContainer || totalSlides === 0) return;
            
            function showSlide(index) {
                // Validasi dan normalisasi index
                if (index < 0) {
                    index = totalSlides - 1;
                } else if (index >= totalSlides) {
                    index = 0;
                }
                
                // Update currentSlide
                currentSlide = index;
                
                // Update transform untuk efek slide
                const carousel = document.querySelector('.banner-carousel');
                const carouselWidth = carousel ? carousel.offsetWidth : window.innerWidth;
                const translateX = -currentSlide * carouselWidth;
                slidesContainer.style.transform = `translateX(${translateX}px)`;
                
                // Update dots
                dots.forEach((dot, i) => {
                    if (i === currentSlide) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
            
            function changeSlide(direction) {
                // Hitung index baru berdasarkan currentSlide saat ini
                let newIndex = currentSlide + direction;
                
                // Tidak loop - hanya bergerak jika masih dalam range
                if (newIndex < 0 || newIndex >= totalSlides) {
                    // Tidak melakukan apa-apa jika sudah di batas
                    return;
                }
                
                // Update slide
                showSlide(newIndex);
            }
            
            function goToSlide(index) {
                showSlide(index);
            }
            
            // Recalculate on window resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    showSlide(currentSlide);
                }, 250);
            });
            
            // Expose functions globally
            window.showSlide = showSlide;
            window.changeSlide = changeSlide;
            window.goToSlide = goToSlide;
            
            // Initialize first slide
            currentSlide = 0;
            showSlide(0);
            
            carouselInitialized = true;
            
            // Auto slide - kembali ke slide pertama dengan animasi setelah slide terakhir
            setInterval(() => {
                if (currentSlide < totalSlides - 1) {
                    // Masih ada slide berikutnya, lanjut ke slide berikutnya
                    changeSlide(1);
                } else {
                    // Sudah di slide terakhir, kembali ke slide pertama dengan animasi slide
                    // Tambahkan slide 1 duplikat di akhir untuk efek slide yang smooth
                    const firstSlide = slides[0].cloneNode(true);
                    firstSlide.style.minWidth = '100%';
                    firstSlide.style.width = '100%';
                    slidesContainer.appendChild(firstSlide);
                    
                    // Geser ke slide duplikat (yang sebenarnya slide 1)
                    const carousel = document.querySelector('.banner-carousel');
                    const carouselWidth = carousel ? carousel.offsetWidth : window.innerWidth;
                    slidesContainer.style.transform = `translateX(-${totalSlides * carouselWidth}px)`;
                    
                    // Setelah transisi selesai, langsung jump ke slide 1 asli tanpa transisi
                    setTimeout(() => {
                        slidesContainer.style.transition = 'none';
                        slidesContainer.removeChild(firstSlide);
                        currentSlide = 0;
                        slidesContainer.style.transform = `translateX(0px)`;
                        
                        // Update dots
                        dots.forEach((dot, i) => {
                            if (i === 0) {
                                dot.classList.add('active');
                            } else {
                                dot.classList.remove('active');
                            }
                        });
                        
                        // Re-enable transisi
                        setTimeout(() => {
                            slidesContainer.style.transition = 'transform 1.5s ease-in-out';
                        }, 50);
                    }, 1500); // Tunggu transisi selesai (1.5s)
                }
            }, 8000);
        }
        
        // Initialize when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCarousel);
        } else {
            initCarousel();
        }

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuClose = document.getElementById('mobileMenuClose');

        mobileMenuBtn?.addEventListener('click', function() {
            mobileMenu.classList.add('show');
        });

        mobileMenuClose?.addEventListener('click', function() {
            mobileMenu.classList.remove('show');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.mobile-menu-item').forEach(item => {
            item.addEventListener('click', function() {
                mobileMenu.classList.remove('show');
            });
        });

        // WhatsApp Popup
        let whatsappPopupShown = localStorage.getItem('whatsappPopupShown');
        const whatsappPopup = document.getElementById('whatsappPopup');
        const whatsappBtn = document.getElementById('whatsappBtn');

        // Show popup after 3 seconds if not shown before
        if (!whatsappPopupShown) {
            setTimeout(() => {
                whatsappPopup.classList.add('show');
            }, 3000);
        }

        function closeWhatsAppPopup() {
            whatsappPopup.classList.remove('show');
            localStorage.setItem('whatsappPopupShown', 'true');
        }

        // Show popup when hovering over WhatsApp button
        whatsappBtn?.addEventListener('mouseenter', function() {
            whatsappPopup.classList.add('show');
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar shrink on scroll
        let lastScroll = 0;
        const navbar = document.getElementById('mainNavbar');
        const navbarContent = document.getElementById('navbarContent');
        const navbarLogo = document.getElementById('navbarLogo');
        const navbarLinks = document.querySelectorAll('.navbar-link');

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 50) {
                // Shrink navbar when scrolling down
                navbarContent.classList.add('py-2');
                navbarContent.classList.remove('py-4');
                navbarLogo.classList.add('h-12');
                navbarLogo.classList.remove('h-16');
                navbarLinks.forEach(link => {
                    link.classList.add('text-sm');
                    link.classList.remove('text-base');
                });
            } else {
                // Restore navbar when at top
                navbarContent.classList.add('py-4');
                navbarContent.classList.remove('py-2');
                navbarLogo.classList.add('h-16');
                navbarLogo.classList.remove('h-12');
                navbarLinks.forEach(link => {
                    link.classList.add('text-base');
                    link.classList.remove('text-sm');
                });
            }

            lastScroll = currentScroll;
        });
    </script>
</body>

</html>
