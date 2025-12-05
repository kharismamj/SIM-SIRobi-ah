<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with(['siswa.kelas', 'mapel']);

        // Filter berdasarkan siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter berdasarkan mapel
        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }

        // Filter berdasarkan kelas (melalui siswa)
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal', '<=', $request->tanggal_sampai);
        }

        $absensis = $query->latest()->get();
        $kelas = Kelas::all();
        $mapels = Mapel::all();
        $siswas = Siswa::all();
        return view('absensi.index', compact('absensis', 'kelas', 'mapels', 'siswas'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::all();
        $mapels = Mapel::all();
        return view('absensi.create', compact('kelas', 'mapels'));
    }

    public function getSiswaByKelas($kelasId)
    {
        $siswas = Siswa::where('kelas_id', $kelasId)->get();
        return response()->json($siswas);
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapel,id',
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:siswa,id',
            'absensi.*.status' => 'required|in:Hadir,Izin,Sakit,Alpa',
        ]);

        foreach ($request->absensi as $absensiData) {
            // Cek apakah sudah ada absensi untuk siswa, mapel, dan tanggal yang sama
            $existing = Absensi::where('siswa_id', $absensiData['siswa_id'])
                ->where('mapel_id', $request->mapel_id)
                ->where('tanggal', $request->tanggal)
                ->first();

            if ($existing) {
                // Update jika sudah ada
                $existing->update([
                    'status' => $absensiData['status']
                ]);
            } else {
                // Create baru jika belum ada
                Absensi::create([
                    'siswa_id' => $absensiData['siswa_id'],
                    'mapel_id' => $request->mapel_id,
                    'tanggal' => $request->tanggal,
                    'status' => $absensiData['status']
                ]);
            }
        }

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil disimpan.');
    }

    public function show(Absensi $absensi)
    {
        $absensi->load(['siswa', 'mapel']);
        return view('absensi.show', compact('absensi'));
    }

    public function edit(Absensi $absensi)
    {
        $this->checkCanEdit();
        
        $siswas = Siswa::all();
        $mapels = Mapel::all();
        return view('absensi.edit', compact('absensi', 'siswas', 'mapels'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mapel,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
        ]);

        $absensi->update($request->all());

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil diupdate.');
    }

    public function destroy(Absensi $absensi)
    {
        $this->checkCanEdit();
        
        $absensi->delete();

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }
}
