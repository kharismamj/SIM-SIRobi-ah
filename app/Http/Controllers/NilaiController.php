<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Tugas;
use App\Models\Siswa;
use App\Models\Raport;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Nilai::with(['siswa.kelas', 'tugas']);

        // Filter berdasarkan siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter berdasarkan tugas
        if ($request->filled('tugas_id')) {
            $query->where('tugas_id', $request->tugas_id);
        }

        // Filter berdasarkan kelas (melalui siswa)
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        // Filter berdasarkan nilai (range)
        if ($request->filled('nilai_min')) {
            $query->where('nilai', '>=', $request->nilai_min);
        }
        if ($request->filled('nilai_max')) {
            $query->where('nilai', '<=', $request->nilai_max);
        }

        $nilais = $query->latest()->get();
        $tugas = Tugas::all();
        $siswas = Siswa::all();
        $kelas = \App\Models\Kelas::all();
        return view('nilai.index', compact('nilais', 'tugas', 'siswas', 'kelas'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $tugas = Tugas::with(['mapel', 'kelas'])->get();
        return view('nilai.create', compact('tugas'));
    }

    public function getSiswaByTugas($tugasId)
    {
        $tugas = Tugas::findOrFail($tugasId);
        
        if (!$tugas->kelas_id) {
            return response()->json(['error' => 'Tugas ini tidak memiliki kelas'], 400);
        }
        
        $siswas = Siswa::where('kelas_id', $tugas->kelas_id)
            ->orderBy('nama')
            ->get();
            
        return response()->json([
            'siswas' => $siswas,
            'tugas' => [
                'id' => $tugas->id,
                'judul' => $tugas->judul,
                'kelas' => $tugas->kelas->nama_kelas ?? '-',
                'mapel' => $tugas->mapel->nama_mapel ?? '-',
            ]
        ]);
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'nilai' => 'required|array',
            'nilai.*.siswa_id' => 'required|exists:siswa,id',
            'nilai.*.nilai' => 'nullable|numeric|min:0|max:100',
            'nilai.*.keterangan' => 'nullable|string|max:255',
            'tanggal_dinilai' => 'nullable|date',
        ]);

        $tugasId = $request->tugas_id;
        $tanggalDinilai = $request->tanggal_dinilai ?? now()->toDateString();
        
        $successCount = 0;
        $updateCount = 0;
        $skipCount = 0;

        foreach ($request->nilai as $nilaiData) {
            // Skip jika nilai kosong
            if (empty($nilaiData['nilai']) || $nilaiData['nilai'] === '') {
                $skipCount++;
                continue;
            }

            // Cek apakah sudah ada nilai untuk siswa dan tugas yang sama
            $existing = Nilai::where('siswa_id', $nilaiData['siswa_id'])
                ->where('tugas_id', $tugasId)
                ->first();

            if ($existing) {
                // Update jika sudah ada
                $existing->update([
                    'nilai' => $nilaiData['nilai'],
                    'keterangan' => $nilaiData['keterangan'] ?? null,
                    'tanggal_dinilai' => $tanggalDinilai,
                ]);
                $updateCount++;
            } else {
                // Create baru jika belum ada
                Nilai::create([
                    'tugas_id' => $tugasId,
                    'siswa_id' => $nilaiData['siswa_id'],
                    'nilai' => $nilaiData['nilai'],
                    'keterangan' => $nilaiData['keterangan'] ?? null,
                    'tanggal_dinilai' => $tanggalDinilai,
                ]);
                $successCount++;
            }
        }

        $message = 'Nilai berhasil disimpan. ';
        if ($successCount > 0) {
            $message .= "Ditambahkan: {$successCount} siswa. ";
        }
        if ($updateCount > 0) {
            $message .= "Diupdate: {$updateCount} siswa. ";
        }
        if ($skipCount > 0) {
            $message .= "Dilewati: {$skipCount} siswa (nilai kosong).";
        }

        // Cari raport yang terkait dengan siswa yang nilainya diubah
        $affectedSiswaIds = [];
        foreach ($request->nilai as $nilaiData) {
            if (!empty($nilaiData['nilai']) && $nilaiData['nilai'] !== '') {
                $affectedSiswaIds[] = $nilaiData['siswa_id'];
            }
        }
        
        $raports = Raport::whereIn('siswa_id', array_unique($affectedSiswaIds))
            ->with(['siswa'])
            ->get()
            ->map(function($raport) {
                return [
                    'id' => $raport->id,
                    'siswa_nama' => $raport->siswa->nama,
                    'semester' => $raport->semester,
                    'tahun_ajaran' => $raport->tahun_ajaran,
                ];
            });

        return redirect()->route('nilai.index')
            ->with('success', trim($message))
            ->with('raports', $raports->toArray())
            ->with('show_regenerate_notice', true);
    }

    public function show(Nilai $nilai)
    {
        $nilai->load(['siswa', 'tugas']);
        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $this->checkCanEdit();
        
        $tugas = Tugas::all();
        $siswas = Siswa::all();
        return view('nilai.edit', compact('nilai', 'tugas', 'siswas'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'siswa_id' => 'required|exists:siswa,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $nilai->update($request->all());

        // Cari raport yang terkait dengan siswa ini
        $raports = Raport::where('siswa_id', $request->siswa_id)
            ->with(['siswa'])
            ->get()
            ->map(function($raport) {
                return [
                    'id' => $raport->id,
                    'siswa_nama' => $raport->siswa->nama,
                    'semester' => $raport->semester,
                    'tahun_ajaran' => $raport->tahun_ajaran,
                ];
            });

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil diupdate.')
            ->with('raports', $raports->toArray())
            ->with('show_regenerate_notice', true);
    }

    public function destroy(Nilai $nilai)
    {
        $this->checkCanEdit();
        
        $nilai->delete();

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil dihapus.');
    }
}
