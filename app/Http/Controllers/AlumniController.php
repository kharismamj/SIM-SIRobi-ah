<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    public function index(Request $request)
    {
        $this->checkCanEdit();
        
        $query = Alumni::with(['siswa', 'kelasTerakhir']);

        // Filter berdasarkan nama (melalui relasi siswa)
        if ($request->filled('nama')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama . '%');
            });
        }

        // Filter berdasarkan tahun lulus
        if ($request->filled('tahun_lulus')) {
            $query->where('tahun_lulus', $request->tahun_lulus);
        }

        // Filter berdasarkan kelas terakhir
        if ($request->filled('kelas_terakhir')) {
            $query->whereHas('kelasTerakhir', function($q) use ($request) {
                $q->where('nama_kelas', 'like', '%' . $request->kelas_terakhir . '%');
            });
        }

        $alumni = $query->latest('tahun_lulus')->latest()->get();
        
        // Ambil daftar tahun lulus untuk filter
        $tahunLulus = Alumni::select('tahun_lulus')
            ->distinct()
            ->orderBy('tahun_lulus', 'desc')
            ->pluck('tahun_lulus');

        return view('alumni.index', compact('alumni', 'tahunLulus'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        // Hanya tampilkan siswa kelas 9 yang aktif
        $siswas = Siswa::with('kelas')
            ->where('status', 'Aktif')
            ->whereHas('kelas', function($query) {
                $query->where('tingkat', 9);
            })
            ->get();
        
        return view('alumni.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'siswa_id' => 'required|array',
            'siswa_id.*' => 'exists:siswa,id',
            'tahun_lulus' => 'required|integer|min:2000|max:2100',
            'keterangan' => 'nullable|string',
        ]);

        $count = 0;
        $errors = [];
        
        try {
            \DB::beginTransaction();
            
            foreach ($request->siswa_id as $siswaId) {
                $siswa = Siswa::with('kelas')->findOrFail($siswaId);
                
                // Cek apakah sudah ada di alumni
                $existingAlumni = Alumni::where('siswa_id', $siswa->id)->first();
                if ($existingAlumni) {
                    $errors[] = "Siswa {$siswa->nama} sudah terdaftar sebagai alumni.";
                    continue; // Skip jika sudah ada
                }

                // Simpan kelas terakhir sebelum di-set null
                $kelasTerakhirId = $siswa->kelas_id;
                
                if (!$kelasTerakhirId) {
                    $errors[] = "Siswa {$siswa->nama} tidak memiliki kelas. Tidak dapat diluluskan.";
                    continue;
                }

                // Buat data alumni dengan struktur normalisasi
                $alumni = Alumni::create([
                    'siswa_id' => $siswa->id,
                    'kelas_terakhir_id' => $kelasTerakhirId,
                    'tahun_lulus' => $request->tahun_lulus,
                    'keterangan' => $request->keterangan,
                ]);
                
                // Load relasi untuk menghindari error
                $alumni->load('kelasTerakhir');

                // Update status siswa menjadi Lulus
                $siswa->update([
                    'status' => 'Lulus',
                    'kelas_id' => null, // Hapus kelas karena sudah lulus
                ]);

                $count++;
            }
            
            \DB::commit();
            
            if ($count > 0) {
                $message = $count . ' siswa berhasil diluluskan dan ditambahkan ke data alumni.';
                if (!empty($errors)) {
                    $message .= ' ' . implode(' ', $errors);
                }
                return redirect()->route('alumni.index')
                    ->with('success', $message);
            } else {
                return redirect()->back()
                    ->with('error', 'Tidak ada siswa yang dapat diluluskan. ' . implode(' ', $errors))
                    ->withInput();
            }
            
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $this->checkCanEdit();
        
        // Load alumni dengan relasi
        $alumni = Alumni::with(['siswa', 'kelasTerakhir'])->findOrFail($id);
        
        // Jika siswa masih null padahal siswa_id ada, coba load manual
        if (!$alumni->siswa && $alumni->siswa_id) {
            $siswa = Siswa::find($alumni->siswa_id);
            if ($siswa) {
                $alumni->setRelation('siswa', $siswa);
            } else {
                // Log untuk debugging
                \Log::warning("Alumni ID {$alumni->id} memiliki siswa_id {$alumni->siswa_id} tetapi siswa tidak ditemukan di database");
            }
        }
        
        return view('alumni.show', compact('alumni'));
    }

    // Method destroy dinonaktifkan - data alumni tidak dapat dihapus
    // public function destroy($id)
    // {
    //     $this->checkCanEdit();
    //     
    //     $alumni = Alumni::findOrFail($id);
    //     $alumni->delete();
    //
    //     return redirect()->route('alumni.index')
    //         ->with('success', 'Data alumni berhasil dihapus.');
    // }
}
