<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\KonfigurasiPembayaranController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\RaportController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\JurnalMengajarController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SarprasController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\KenaikanKelasController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfilSekolahController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PengumumanController;

// Welcome page (default route)
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Berita - Public route untuk detail (harus di luar middleware auth dan sebelum resource route)
Route::get('berita/{id}', [WelcomeController::class, 'showBerita'])
    ->where('id', '[0-9]+')
    ->name('berita.public.show');

// Pendaftaran Online - Public routes
Route::get('pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
Route::get('/verify-email', [AuthController::class, 'showVerifyEmail'])->name('verify-email');
Route::get('/verify-email/{token}', [AuthController::class, 'verifyEmail'])->name('verify.email');
Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->name('resend.verification');
Route::get('/pending-approval', [AuthController::class, 'pendingApproval'])->name('pending-approval');

// Password reset routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected routes
Route::middleware(['auth', \App\Http\Middleware\CheckEmailVerifiedAndApproved::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User management - hanya untuk Administrator
    Route::resource('user', UserController::class);
    Route::patch('user/{id}/approve', [UserController::class, 'approve'])->name('user.approve');
    Route::patch('user/{id}/reject', [UserController::class, 'reject'])->name('user.reject');
    
    // Profil Sekolah - hanya untuk Administrator
    Route::get('profil-sekolah', [ProfilSekolahController::class, 'index'])->name('profil-sekolah.index');
    Route::get('profil-sekolah/edit', [ProfilSekolahController::class, 'edit'])->name('profil-sekolah.edit');
    Route::put('profil-sekolah', [ProfilSekolahController::class, 'update'])->name('profil-sekolah.update');

    // Resource routes
    // Route khusus harus diletakkan sebelum resource route
    Route::get('guru/export', [GuruController::class, 'export'])->name('guru.export');
    Route::get('guru/template', [GuruController::class, 'downloadTemplate'])->name('guru.template');
    Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');
    Route::resource('guru', GuruController::class);

    Route::get('siswa/export', [SiswaController::class, 'export'])->name('siswa.export');
    Route::get('siswa/template', [SiswaController::class, 'downloadTemplate'])->name('siswa.template');
    Route::post('siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::resource('siswa', SiswaController::class);
    
    // Mutasi routes - urutan penting: spesifik dulu, baru yang dengan parameter
    Route::get('mutasi', [MutasiController::class, 'index'])->name('mutasi.index');
    Route::get('mutasi/create', [MutasiController::class, 'create'])->name('mutasi.create');
    Route::post('mutasi', [MutasiController::class, 'store'])->name('mutasi.store');
    Route::get('mutasi/{id}/cetak-surat', [MutasiController::class, 'cetakSurat'])->name('mutasi.cetak-surat');
    Route::get('mutasi/{id}', [MutasiController::class, 'show'])->name('mutasi.show');
    Route::delete('mutasi/{id}', [MutasiController::class, 'destroy'])->name('mutasi.destroy');
    
    // Kenaikan kelas routes
    Route::get('kenaikan-kelas', [KenaikanKelasController::class, 'index'])->name('kenaikan-kelas.index');
    Route::post('kenaikan-kelas/naik-kelas', [KenaikanKelasController::class, 'naikKelas'])->name('kenaikan-kelas.naik-kelas');
    Route::post('kenaikan-kelas/naik-kelas-bulk', [KenaikanKelasController::class, 'naikKelasBulk'])->name('kenaikan-kelas.naik-kelas-bulk');
    
    // Alumni routes
    Route::resource('alumni', AlumniController::class)->except(['edit', 'update', 'destroy']);
    Route::resource('kelas', KelasController::class);
    // Route khusus mapel harus diletakkan sebelum resource route
    Route::get('mapel/export', [MapelController::class, 'export'])->name('mapel.export');
    Route::post('mapel/import', [MapelController::class, 'import'])->name('mapel.import');
    Route::resource('mapel', MapelController::class);
    Route::post('jadwal/config', [JadwalController::class, 'saveConfig'])->name('jadwal.config.save');
    Route::post('jadwal/copy-config', [JadwalController::class, 'copyConfig'])->name('jadwal.config.copy');
    Route::post('jadwal/save-cell', [JadwalController::class, 'saveJadwalCell'])->name('jadwal.save-cell');
    Route::post('jadwal/save-all', [JadwalController::class, 'saveAllJadwal'])->name('jadwal.save-all');
    Route::get('jadwal/download-pdf', [JadwalController::class, 'downloadPdf'])->name('jadwal.download-pdf');
    Route::resource('jadwal', JadwalController::class);
    Route::resource('absensi', AbsensiController::class);
    Route::get('absensi/get-siswa/{kelasId}', [AbsensiController::class, 'getSiswaByKelas'])->name('absensi.get-siswa');
    // Route khusus keuangan harus diletakkan sebelum resource route
    Route::get('keuangan/preview', [KeuanganController::class, 'preview'])->name('keuangan.preview');
    Route::get('keuangan/laporan/cetak', [KeuanganController::class, 'laporan'])->name('keuangan.laporan');
    Route::get('keuangan/pembayaran/syahriyyah', [KeuanganController::class, 'pembayaranSyahriyyah'])->name('keuangan.pembayaran.syahriyyah');
    Route::get('keuangan/pembayaran/daftar-ulang', [KeuanganController::class, 'pembayaranDaftarUlang'])->name('keuangan.pembayaran.daftar-ulang');
    Route::get('keuangan/api/siswa', [KeuanganController::class, 'getSiswaByNama'])->name('keuangan.api.siswa');
    Route::get('keuangan/api/tunggakan-syahriyyah/{siswaId}', [KeuanganController::class, 'getTunggakanSyahriyyah'])->name('keuangan.api.tunggakan-syahriyyah');
    Route::get('keuangan/api/tunggakan-daftar-ulang/{siswaId}', [KeuanganController::class, 'getTunggakanDaftarUlang'])->name('keuangan.api.tunggakan-daftar-ulang');
    Route::get('keuangan/tunggakan/{jenis}', [KeuanganController::class, 'detailTunggakan'])->name('keuangan.tunggakan.detail');
    Route::post('keuangan/pembayaran-khusus', [KeuanganController::class, 'storePembayaranKhusus'])->name('keuangan.pembayaran-khusus.store');
    Route::resource('keuangan', KeuanganController::class);
    Route::resource('konfigurasi-pembayaran', KonfigurasiPembayaranController::class)->except(['show', 'create', 'edit']);
    // Tugas routes - menggunakan id eksplisit
    Route::get('tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::get('tugas/create', [TugasController::class, 'create'])->name('tugas.create');
    Route::post('tugas', [TugasController::class, 'store'])->name('tugas.store');
    Route::get('tugas/{id}', [TugasController::class, 'show'])->name('tugas.show')->where('id', '[0-9]+');
    Route::get('tugas/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit')->where('id', '[0-9]+');
    Route::put('tugas/{id}', [TugasController::class, 'update'])->name('tugas.update')->where('id', '[0-9]+');
    Route::patch('tugas/{id}', [TugasController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy')->where('id', '[0-9]+');
    // Nilai routes
    Route::get('nilai/get-siswa/{tugasId}', [NilaiController::class, 'getSiswaByTugas'])->name('nilai.get-siswa');
    Route::resource('nilai', NilaiController::class);
    Route::get('jurnal-mengajar', [JurnalMengajarController::class, 'index'])->name('jurnal-mengajar.index');
    Route::get('jurnal-mengajar/mapel/{mapelId}', [JurnalMengajarController::class, 'showMapel'])->name('jurnal-mengajar.mapel');
    Route::get('jurnal-mengajar/mapel/{mapelId}/create', [JurnalMengajarController::class, 'create'])->name('jurnal-mengajar.create');
    Route::post('jurnal-mengajar/mapel/{mapelId}', [JurnalMengajarController::class, 'store'])->name('jurnal-mengajar.store');
    Route::get('jurnal-mengajar/{jurnalMengajar}', [JurnalMengajarController::class, 'show'])->name('jurnal-mengajar.show');
    Route::get('jurnal-mengajar/{jurnalMengajar}/edit', [JurnalMengajarController::class, 'edit'])->name('jurnal-mengajar.edit');
    Route::put('jurnal-mengajar/{jurnalMengajar}', [JurnalMengajarController::class, 'update'])->name('jurnal-mengajar.update');
    Route::delete('jurnal-mengajar/{jurnalMengajar}', [JurnalMengajarController::class, 'destroy'])->name('jurnal-mengajar.destroy');
    Route::get('kurikulum/{id}/download', [KurikulumController::class, 'download'])->name('kurikulum.download');
    Route::resource('kurikulum', KurikulumController::class);
    Route::resource('sarpras', SarprasController::class);
    Route::resource('saran', SaranController::class)->except(['update']);
    Route::patch('saran/{saran}', [SaranController::class, 'update'])->name('saran.update');
    Route::resource('pengumuman', PengumumanController::class);

    // Raport routes
    // Route khusus harus diletakkan sebelum resource route
    Route::get('raport/config', [RaportController::class, 'config'])->name('raport.config');
    Route::post('raport/config', [RaportController::class, 'updateConfig'])->name('raport.config.update');
    Route::get('raport/{raport}/cetak', [RaportController::class, 'cetak'])->name('raport.cetak');
    Route::post('raport/{raport}/regenerate', [RaportController::class, 'regenerateNilai'])->name('raport.regenerate');
    Route::resource('raport', RaportController::class);
    Route::resource('prestasi', PrestasiController::class);
    
    // Berita - hanya untuk Administrator
    Route::resource('berita', BeritaController::class);
    
    // Program - hanya untuk Administrator
    Route::resource('program', ProgramController::class);
    
    // Pendaftaran Online - Admin routes (hanya untuk Administrator)
    Route::get('pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('pendaftaran/{pendaftaran}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::get('pendaftaran/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('pendaftaran/{pendaftaran}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::delete('pendaftaran/{pendaftaran}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

    // Bantuan route
    Route::get('bantuan', [BantuanController::class, 'index'])->name('bantuan');

    // Profil routes
    Route::get('profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
});
