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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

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

        .navbar {
            background: linear-gradient(135deg, var(--lilac-400) 0%, var(--lilac-800) 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-lilac {
            background: var(--lilac-400);
            border: none;
            color: white;
            transition: all 0.3s;
        }

        .btn-lilac:hover {
            background: var(--lilac-800);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(180, 142, 173, 0.3);
        }

        .card-lilac {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .card-lilac-header {
            background: linear-gradient(135deg, var(--lilac-400) 0%, var(--lilac-400) 100%);
            color: white;
            border-radius: 12px 12px 0 0;
            padding: 1rem 1.5rem;
        }

        .sidebar {
            background: linear-gradient(180deg, var(--lilac-400) 0%, var(--lilac-800) 100%);
            min-height: calc(100vh - 56px);
            color: white;
        }

        .sidebar-item {
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 8px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .sidebar-item.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .table-lilac thead {
            background: var(--lilac-100);
            color: var(--lilac-400);
        }

        .sidebar-submenu {
            display: none;
            padding-left: 1.5rem;
        }

        .sidebar-submenu.show {
            display: block;
        }

        .sidebar-menu-toggle {
            cursor: pointer;
            user-select: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .sidebar-menu-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .sidebar-submenu .sidebar-item {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .sidebar-menu-toggle::after {
            content: '';
            display: inline-block;
            width: 0.5rem;
            height: 0.5rem;
            border-right: 2px solid currentColor;
            border-bottom: 2px solid currentColor;
            transform: rotate(-45deg);
            transition: transform 0.3s ease;
        }

        .sidebar-menu-toggle.collapsed::after {
            transform: rotate(45deg);
        }
        
        /* Pagination arrow size - make previous/next arrows smaller */
        .pagination .page-link {
            padding: 0.375rem 0.5rem;
            font-size: 0.875rem;
        }
        /* Make previous/next buttons smaller */
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            padding: 0.375rem 0.4rem;
            font-size: 0.7rem;
            line-height: 1.2;
        }
        /* Target the chevron spans inside previous/next */
        .pagination .page-item:first-child .page-link span,
        .pagination .page-item:last-child .page-link span {
            font-size: 0.7rem;
            display: inline-block;
            transform: scale(0.8);
        }
        /* Make sure the arrow symbols are smaller */
        .pagination .page-item:first-child .page-link span[aria-hidden="true"],
        .pagination .page-item:last-child .page-link span[aria-hidden="true"] {
            font-size: 0.65rem;
            line-height: 1;
        }
    </style>

    @stack('styles')
</head>

<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/dashboard">
                <img src="{{ asset('images/logo-robiah3.png') }}" alt="Logo SIRobi'ah" style="height: 45px; width: auto; object-fit: contain;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('saran.index') }}">
                            <i class="bi bi-chat-left-text me-1"></i>Saran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bantuan') }}">
                            <i class="bi bi-question-circle me-1"></i>Bantuan
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            @if(Auth::user()->avatar)
                                @if(str_starts_with(Auth::user()->avatar, 'http'))
                                    <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                @endif
                            @else
                                <i class="bi bi-person-circle me-1"></i>
                            @endif
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profil.show') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="d-flex flex-column" style="min-height: calc(100vh - 56px);">
        <div class="container-fluid flex-grow-1">
            <div class="row">
                <div class="col-md-2 sidebar p-0">
                    <div class="p-3">
                        <h6 class="text-uppercase fw-bold mb-3">Menu</h6>
                        <a href="/dashboard" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        
                        @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('user.index') }}" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-people-fill me-2"></i>Manajemen User
                        </a>
                        
                        <!-- Submenu Manajemen Sekolah -->
                        <div class="sidebar-menu-toggle text-white" onclick="toggleSubmenu(this)">
                            <span><i class="bi bi-building me-2"></i>Manajemen Sekolah</span>
                        </div>
                        <div class="sidebar-submenu">
                            <a href="{{ route('profil-sekolah.index') }}" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-building me-2"></i>Profil Sekolah
                            </a>
                            <a href="{{ route('berita.index') }}" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-newspaper me-2"></i>Berita
                            </a>
                            <a href="{{ route('program.index') }}" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-bookmark-star me-2"></i>Program
                            </a>
                        </div>
                        
                        <a href="{{ route('pendaftaran.index') }}" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-clipboard-check me-2"></i>Pendaftaran Online
                        </a>
                        @endif
                        
                        @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('pengumuman.index') }}" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-megaphone me-2"></i>Pengumuman
                        </a>
                        @endif
                        
                        <!-- Submenu Siswa -->
                        <div class="sidebar-menu-toggle text-white" onclick="toggleSubmenu(this)">
                            <span><i class="bi bi-people me-2"></i>Siswa</span>
                        </div>
                        <div class="sidebar-submenu">
                            <a href="/siswa" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-people me-2"></i>Data Siswa
                            </a>
                            @if(Auth::user()->canEdit())
                                <a href="/mutasi" class="text-white text-decoration-none sidebar-item d-block">
                                    <i class="bi bi-arrow-left-right me-2"></i>Mutasi Siswa
                                </a>
                                <a href="/kenaikan-kelas" class="text-white text-decoration-none sidebar-item d-block">
                                    <i class="bi bi-arrow-up-circle me-2"></i>Kenaikan Kelas
                                </a>
                                <a href="/alumni" class="text-white text-decoration-none sidebar-item d-block">
                                    <i class="bi bi-mortarboard me-2"></i>Alumni
                                </a>
                            @endif
                        </div>
                        
                        <a href="/guru" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-person-badge me-2"></i>Guru
                        </a>
                        <a href="/kelas" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-building me-2"></i>Kelas
                        </a>

                        <!-- Submenu Akademik -->
                        <div class="sidebar-menu-toggle text-white" onclick="toggleSubmenu(this)">
                            <span><i class="bi bi-book me-2"></i>Akademik</span>
                        </div>
                        <div class="sidebar-submenu">
                            <a href="/mapel" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-book me-2"></i>Mata Pelajaran
                            </a>
                            <a href="/jadwal" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-calendar3 me-2"></i>Jadwal
                            </a>
                            <a href="/jurnal-mengajar" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-journal-text me-2"></i>Jurnal Mengajar
                            </a>
                            <a href="/absensi" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-clipboard-check me-2"></i>Absensi
                            </a>
                        </div>

                        @if(Auth::check() && (Auth::user()->isAdmin() || Auth::user()->role == 'Bendahara'))
                        <a href="/keuangan" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-cash-coin me-2"></i>Keuangan
                        </a>
                        @endif

                        <!-- Submenu Penilaian -->
                        <div class="sidebar-menu-toggle text-white" onclick="toggleSubmenu(this)">
                            <span><i class="bi bi-star me-2"></i>Penilaian</span>
                        </div>
                        <div class="sidebar-submenu">
                            <a href="/tugas" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-journal-text me-2"></i>Tugas
                            </a>
                            <a href="/nilai" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-star me-2"></i>Nilai
                            </a>
                        </div>

                        <a href="/kurikulum" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-folder2-open me-2"></i>Kurikulum
                        </a>

                        <a href="/sarpras" class="text-white text-decoration-none sidebar-item d-block">
                            <i class="bi bi-box-seam me-2"></i>Sarana & Prasarana
                        </a>

                        @if(Auth::check() && (Auth::user()->isAdmin() || Auth::user()->role == 'Wali Kelas'))
                        <!-- Submenu Wali Kelas -->
                        <div class="sidebar-menu-toggle text-white" onclick="toggleSubmenu(this)">
                            <span><i class="bi bi-person-check me-2"></i>Wali Kelas</span>
                        </div>
                        <div class="sidebar-submenu">
                            <a href="/raport" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-file-earmark-text me-2"></i>Raport
                            </a>
                            <a href="/prestasi" class="text-white text-decoration-none sidebar-item d-block">
                                <i class="bi bi-trophy me-2"></i>Prestasi
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-10 p-4">
                    @yield('content')
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="py-3" style="background-color: var(--lilac-400); color: white; text-align: center;">
            <div class="container-fluid">
                <p class="mb-0">
                    <small>&copy; {{ date('Y') }} SIRobi'ah - Sistem Informasi Manajemen Madrasah Tsanawiyah Robi'ah. All rights reserved.</small>
                </p>
            </div>
        </footer>
    </div>
    @endauth

    @guest
    @yield('content')
    @endguest

    @stack('scripts')

    <!-- Global SweetAlert2 untuk Session Messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Skip jika halaman pendaftaran (karena sudah punya script khusus)
            if (window.location.pathname.includes('/pendaftaran/create')) {
                return;
            }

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

            // Handle validation errors (hanya jika tidak ada script khusus)
            @if($errors->any() && !request()->is('pendaftaran/create'))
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

    @auth
    <script>
        // Session timeout: 6 jam = 360 menit = 21600 detik = 21600000 milliseconds
        let sessionTimeout = 21600000; // 6 jam dalam milliseconds
        let warningTime = 300000; // 5 menit sebelum expire (dalam milliseconds)
        let lastActivity = Date.now();
        let warningShown = false;
        let lastPing = Date.now();
        let pingThrottle = 60000; // Ping server maksimal setiap 1 menit

        // Ping server untuk reset session di server (dengan throttle)
        function pingServer() {
            let now = Date.now();
            if (now - lastPing < pingThrottle) {
                return; // Skip jika baru saja ping
            }
            lastPing = now;

            fetch('{{ route("dashboard") }}', {
                method: 'HEAD',
                credentials: 'same-origin',
                cache: 'no-cache'
            }).catch(function(error) {
                console.log('Ping server error:', error);
            });
        }

        // Reset timer pada aktivitas user
        function resetSessionTimer() {
            lastActivity = Date.now();
            clearTimeout(window.sessionTimer);
            clearTimeout(window.warningTimer);
            warningShown = false;

            // Ping server untuk reset session di server (hanya saat ada aktivitas)
            pingServer();

            // Set timer untuk warning (5 menit sebelum expire)
            window.warningTimer = setTimeout(function() {
                if (!warningShown && (Date.now() - lastActivity) >= (sessionTimeout - warningTime)) {
                    warningShown = true;
                    Swal.fire({
                        title: 'Peringatan Session',
                        text: 'Session Anda akan berakhir dalam 5 menit karena tidak ada aktivitas. Klik OK untuk melanjutkan atau Cancel untuk logout.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'OK',
                        cancelButtonText: 'Logout',
                        confirmButtonColor: '#B48EAD',
                        cancelButtonColor: '#dc3545'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Refresh halaman untuk reset session
                            window.location.reload();
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            // Logout
                            window.location.href = '{{ route("logout") }}';
                        }
                    });
                }
            }, sessionTimeout - warningTime);

            // Set timer untuk auto logout
            window.sessionTimer = setTimeout(function() {
                Swal.fire({
                    title: 'Session Berakhir',
                    text: 'Session Anda telah berakhir karena tidak ada aktivitas selama 6 jam. Anda akan diarahkan ke halaman login.',
                    icon: 'info',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#B48EAD',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = '{{ route("login") }}';
                });
            }, sessionTimeout);
        }

        // Reset timer pada event user activity (dengan debounce)
        let activityTimeout;
        ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click'].forEach(function(event) {
            document.addEventListener(event, function() {
                clearTimeout(activityTimeout);
                activityTimeout = setTimeout(resetSessionTimer, 1000); // Debounce 1 detik
            }, true);
        });

        // Initialize timer saat halaman dimuat
        resetSessionTimer();

        // Cleanup saat halaman ditutup
        window.addEventListener('beforeunload', function() {
            clearTimeout(window.sessionTimer);
            clearTimeout(window.warningTimer);
            clearTimeout(activityTimeout);
        });

        // Toggle submenu
        function toggleSubmenu(element) {
            const submenu = element.nextElementSibling;
            if (submenu && submenu.classList.contains('sidebar-submenu')) {
                submenu.classList.toggle('show');
                element.classList.toggle('collapsed');
            }
        }
        
        // Global handler for delete forms with confirm
        document.addEventListener('DOMContentLoaded', function() {
            // Handle forms with onsubmit="return confirm(...)"
            document.querySelectorAll('form').forEach(form => {
                const onsubmitAttr = form.getAttribute('onsubmit');
                if (onsubmitAttr && onsubmitAttr.includes('confirm')) {
                    const messageMatch = onsubmitAttr.match(/confirm\(['"]([^'"]+)['"]\)/);
                    const message = messageMatch ? messageMatch[1] : 'Yakin ingin menghapus?';
                    
                    form.removeAttribute('onsubmit');
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const form = this;
                        
                        Swal.fire({
                            title: 'Yakin?',
                            text: message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                }
            });
            
            // Handle forms with class delete-form
            document.querySelectorAll('form.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    Swal.fire({
                        title: 'Yakin?',
                        text: 'Data yang dihapus tidak dapat dikembalikan!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    @endauth
</body>

</html>