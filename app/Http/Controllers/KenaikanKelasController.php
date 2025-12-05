<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KenaikanKelasController extends Controller
{
    public function index()
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::with(['siswa' => function($query) {
            $query->where('status', 'Aktif');
        }])->orderBy('tingkat')->orderBy('nama_kelas')->get();
        
        return view('kenaikan-kelas.index', compact('kelas'));
    }

    public function naikKelas(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'siswa_id' => 'required|array',
            'siswa_id.*' => 'exists:siswa,id',
            'kelas_tujuan_id' => 'required|exists:kelas,id',
        ]);

        $siswaIds = $request->siswa_id;
        $kelasTujuan = Kelas::findOrFail($request->kelas_tujuan_id);

        // Validasi tingkat kelas
        foreach ($siswaIds as $siswaId) {
            $siswa = Siswa::with('kelas')->findOrFail($siswaId);
            
            if (!$siswa->kelas) {
                return redirect()->route('kenaikan-kelas.index')
                    ->with('error', 'Siswa ' . $siswa->nama . ' tidak memiliki kelas.');
            }

            $tingkatAsal = $siswa->kelas->tingkat;
            $tingkatTujuan = $kelasTujuan->tingkat;

            // Validasi aturan kenaikan kelas
            if ($tingkatAsal == 7 && !in_array($tingkatTujuan, [8, 9])) {
                return redirect()->route('kenaikan-kelas.index')
                    ->with('error', 'Kelas 7 hanya bisa naik ke kelas 8 atau 9.');
            }

            if ($tingkatAsal == 8 && $tingkatTujuan != 9) {
                return redirect()->route('kenaikan-kelas.index')
                    ->with('error', 'Kelas 8 hanya bisa naik ke kelas 9.');
            }

            if ($tingkatAsal == 9) {
                return redirect()->route('kenaikan-kelas.index')
                    ->with('error', 'Kelas 9 tidak bisa dinaikkan. Silakan luluskan melalui menu Alumni.');
            }

            $siswa->update([
                'kelas_id' => $request->kelas_tujuan_id,
            ]);
        }

        return redirect()->route('kenaikan-kelas.index')
            ->with('success', count($siswaIds) . ' siswa berhasil dinaikkan ke kelas ' . $kelasTujuan->nama_kelas . '.');
    }

    public function naikKelasBulk(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'kelas_asal_id' => 'required|exists:kelas,id',
            'kelas_tujuan_id' => 'required|exists:kelas,id',
        ]);

        $kelasAsal = Kelas::findOrFail($request->kelas_asal_id);
        $kelasTujuan = Kelas::findOrFail($request->kelas_tujuan_id);

        // Validasi aturan kenaikan kelas
        if ($kelasAsal->tingkat == 7 && !in_array($kelasTujuan->tingkat, [8, 9])) {
            return redirect()->route('kenaikan-kelas.index')
                ->with('error', 'Kelas 7 hanya bisa naik ke kelas 8 atau 9.');
        }

        if ($kelasAsal->tingkat == 8 && $kelasTujuan->tingkat != 9) {
            return redirect()->route('kenaikan-kelas.index')
                ->with('error', 'Kelas 8 hanya bisa naik ke kelas 9.');
        }

        if ($kelasAsal->tingkat == 9) {
            return redirect()->route('kenaikan-kelas.index')
                ->with('error', 'Kelas 9 tidak bisa dinaikkan. Silakan luluskan melalui menu Alumni.');
        }

        $siswas = Siswa::where('kelas_id', $request->kelas_asal_id)
            ->where('status', 'Aktif')
            ->get();

        $count = 0;
        foreach ($siswas as $siswa) {
            $siswa->update([
                'kelas_id' => $request->kelas_tujuan_id,
            ]);
            $count++;
        }

        return redirect()->route('kenaikan-kelas.index')
            ->with('success', $count . ' siswa dari kelas ' . $kelasAsal->nama_kelas . ' berhasil dinaikkan ke kelas ' . $kelasTujuan->nama_kelas . '.');
    }
}
