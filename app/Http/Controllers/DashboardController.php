<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::where('status', 'Aktif')->count();
        $totalGuru = Guru::where('status', 'Aktif')->count();
        $totalKelas = Kelas::count();
        $jadwalHariIni = Jadwal::where('hari', now()->format('l'))->count();
        
        // Ambil pengumuman terbaru (5 terbaru)
        $pengumumans = Pengumuman::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Ambil statistik siswa per kelas
        $statistikKelas = Kelas::withCount(['siswa' => function($query) {
                $query->where('status', 'Aktif');
            }])
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('dashboard.index', compact('totalSiswa', 'totalGuru', 'totalKelas', 'jadwalHariIni', 'pengumumans', 'statistikKelas'));
    }
}










