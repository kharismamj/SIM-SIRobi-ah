<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Prestasi;
use App\Models\ProfilSekolah;
use App\Models\Berita;
use App\Models\Program;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil data guru untuk ditampilkan
        $gurus = Guru::where('status', 'aktif')
            ->orWhereNull('status')
            ->take(8)
            ->get();

        // Ambil data berita dari database (hanya yang published)
        $berita = Berita::where('status', 'Published')
            ->latest('tanggal')
            ->take(4)
            ->get();

        // Ambil prestasi tahun berjalan saja
        $tahunSekarang = date('Y');
        $prestasi = Prestasi::with('siswa')
            ->where('tahun', $tahunSekarang)
            ->latest('tanggal')
            ->take(12)
            ->get();

        // Ambil profil sekolah
        $profilSekolah = ProfilSekolah::first();

        // Ambil program yang aktif, diurutkan berdasarkan urutan
        $programs = Program::where('status', 'aktif')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('welcome', compact('gurus', 'berita', 'prestasi', 'profilSekolah', 'programs'));
    }

    public function showBerita($id)
    {
        $berita = Berita::where('id', $id)
            ->where('status', 'Published')
            ->first();

        if (!$berita) {
            abort(404);
        }

        return view('berita.show', compact('berita'));
    }
}

