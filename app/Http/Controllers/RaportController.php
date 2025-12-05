<?php

namespace App\Http\Controllers;

use App\Models\Raport;
use App\Models\RaportConfig;
use App\Models\RaportNilai;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Tugas;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RaportController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->checkWaliKelasAccess();
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Raport::with(['siswa', 'kelas']);

        // Filter berdasarkan siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter berdasarkan semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        // Filter berdasarkan tahun ajaran
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        $raports = $query->latest()->get();
        $siswas = Siswa::all();
        $kelas = Kelas::all();
        return view('raport.index', compact('raports', 'siswas', 'kelas'));
    }

    public function config()
    {
        $config = RaportConfig::getConfig();
        return view('raport.config', compact('config'));
    }

    public function updateConfig(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'judul_raport' => 'required|string|max:255',
            'bobot_tugas' => 'required|numeric|min:0|max:100',
            'bobot_ulangan' => 'required|numeric|min:0|max:100',
            'bobot_praktik' => 'required|numeric|min:0|max:100',
            'bobot_uts' => 'required|numeric|min:0|max:100',
            'bobot_uas' => 'required|numeric|min:0|max:100',
            'deskripsi_sangat_baik' => 'nullable|string',
            'deskripsi_baik' => 'nullable|string',
            'deskripsi_cukup' => 'nullable|string',
            'deskripsi_kurang' => 'nullable|string',
        ]);

        // Validasi total bobot harus 100
        $totalBobot = $request->bobot_tugas + $request->bobot_ulangan + $request->bobot_praktik +
            $request->bobot_uts + $request->bobot_uas;

        if (abs($totalBobot - 100) > 0.01) {
            return back()->withErrors(['bobot' => 'Total bobot harus sama dengan 100%'])->withInput();
        }

        $config = RaportConfig::getConfig();
        $config->update($request->all());

        return redirect()->route('raport.config')
            ->with('success', 'Konfigurasi raport berhasil diupdate.');
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $siswas = Siswa::with('kelas')->get();
        $kelas = Kelas::all();
        return view('raport.create', compact('siswas', 'kelas'));
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'kelas_id' => 'required|exists:kelas,id',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string',
            'tanggal_raport' => 'required|date',
            'catatan_wali_kelas' => 'nullable|string',
            'saran' => 'nullable|string',
        ]);

        // Check if raport already exists
        $existing = Raport::where('siswa_id', $request->siswa_id)
            ->where('semester', $request->semester)
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->first();

        if ($existing) {
            return back()->withErrors(['raport' => 'Raport untuk siswa, semester, dan tahun ajaran ini sudah ada.'])->withInput();
        }

        $raport = Raport::create($request->all());

        // Generate nilai dari tugas dan nilai
        $this->generateNilai($raport);

        return redirect()->route('raport.index')
            ->with('success', 'Raport berhasil dibuat.');
    }

    private function generateNilai(Raport $raport, $updateExisting = false)
    {
        $config = RaportConfig::getConfig();
        $siswa = $raport->siswa;
        $kelas = $raport->kelas;

        // Get all mapels for this class
        $mapels = Mapel::all();

        foreach ($mapels as $mapel) {
            // Get all tugas for this mapel and class
            $tugas = Tugas::where('mapel_id', $mapel->id)
                ->where('kelas_id', $kelas->id)
                ->get();

            // Calculate average nilai by jenis
            $nilaiTugas = [];
            $nilaiUlangan = [];
            $nilaiPraktik = [];
            $nilaiUts = [];
            $nilaiUas = [];

            foreach ($tugas as $t) {
                $nilai = Nilai::where('tugas_id', $t->id)
                    ->where('siswa_id', $siswa->id)
                    ->first();

                if ($nilai) {
                    if ($t->jenis == 'tugas') {
                        $nilaiTugas[] = $nilai->nilai;
                    } elseif ($t->jenis == 'ulangan') {
                        $nilaiUlangan[] = $nilai->nilai;
                    } elseif ($t->jenis == 'praktik') {
                        $nilaiPraktik[] = $nilai->nilai;
                    } elseif ($t->jenis == 'uts') {
                        $nilaiUts[] = $nilai->nilai;
                    } elseif ($t->jenis == 'uas') {
                        $nilaiUas[] = $nilai->nilai;
                    }
                }
            }

            $avgTugas = !empty($nilaiTugas) ? array_sum($nilaiTugas) / count($nilaiTugas) : null;
            $avgUlangan = !empty($nilaiUlangan) ? array_sum($nilaiUlangan) / count($nilaiUlangan) : null;
            $avgPraktik = !empty($nilaiPraktik) ? array_sum($nilaiPraktik) / count($nilaiPraktik) : null;
            $avgUts = !empty($nilaiUts) ? array_sum($nilaiUts) / count($nilaiUts) : null;
            $avgUas = !empty($nilaiUas) ? array_sum($nilaiUas) / count($nilaiUas) : null;

            // Get existing raport nilai if updating
            $existingRaportNilai = null;
            if ($updateExisting) {
                $existingRaportNilai = \App\Models\RaportNilai::where('raport_id', $raport->id)
                    ->where('mapel_id', $mapel->id)
                    ->first();
            }

            // Calculate nilai akhir (include UTS and UAS if exists)
            $nilaiAkhir = 0;
            $totalBobot = 0;

            if ($avgTugas !== null) {
                $nilaiAkhir += ((float)$avgTugas * (float)$config->bobot_tugas / 100);
                $totalBobot += (float)$config->bobot_tugas;
            }
            if ($avgUlangan !== null) {
                $nilaiAkhir += ((float)$avgUlangan * (float)$config->bobot_ulangan / 100);
                $totalBobot += (float)$config->bobot_ulangan;
            }
            if ($avgPraktik !== null) {
                $nilaiAkhir += ((float)$avgPraktik * (float)$config->bobot_praktik / 100);
                $totalBobot += (float)$config->bobot_praktik;
            }
            
            // Use calculated UTS/UAS from tugas, or preserve manual input if exists
            $finalNilaiUts = $avgUts !== null ? $avgUts : ($existingRaportNilai ? $existingRaportNilai->nilai_uts : null);
            $finalNilaiUas = $avgUas !== null ? $avgUas : ($existingRaportNilai ? $existingRaportNilai->nilai_uas : null);
            
            if ($finalNilaiUts !== null) {
                $nilaiAkhir += ((float)$finalNilaiUts * (float)$config->bobot_uts / 100);
                $totalBobot += (float)$config->bobot_uts;
            }
            if ($finalNilaiUas !== null) {
                $nilaiAkhir += ((float)$finalNilaiUas * (float)$config->bobot_uas / 100);
                $totalBobot += (float)$config->bobot_uas;
            }

            // Normalize if total bobot < 100
            if ($totalBobot > 0 && $totalBobot < 100) {
                $nilaiAkhir = ($nilaiAkhir / $totalBobot) * 100;
            }

            // Determine predikat and deskripsi
            $predikat = $this->getPredikat($nilaiAkhir);
            $deskripsi = $this->getDeskripsi($nilaiAkhir, $config);

            if ($updateExisting && $existingRaportNilai) {
                // Update existing
                $existingRaportNilai->update([
                    'nilai_tugas' => $avgTugas,
                    'nilai_ulangan' => $avgUlangan,
                    'nilai_praktik' => $avgPraktik,
                    'nilai_uts' => $finalNilaiUts,
                    'nilai_uas' => $finalNilaiUas,
                    'nilai_akhir' => $nilaiAkhir,
                    'predikat' => $predikat,
                    'deskripsi_nilai' => $deskripsi,
                ]);
            } else {
                // Create new
                \App\Models\RaportNilai::create([
                    'raport_id' => $raport->id,
                    'mapel_id' => $mapel->id,
                    'nilai_tugas' => $avgTugas,
                    'nilai_ulangan' => $avgUlangan,
                    'nilai_praktik' => $avgPraktik,
                    'nilai_uts' => $finalNilaiUts,
                    'nilai_uas' => $finalNilaiUas,
                    'nilai_akhir' => $nilaiAkhir,
                    'predikat' => $predikat,
                    'deskripsi_nilai' => $deskripsi,
                ]);
            }
        }
    }
    
    public function regenerateNilai(Raport $raport)
    {
        $this->checkCanEdit();
        
        // Regenerate nilai dari tugas terbaru
        $this->generateNilai($raport, true);
        
        return redirect()->route('raport.edit', $raport)
            ->with('success', 'Nilai raport berhasil di-regenerate dari data tugas terbaru.');
    }

    private function getPredikat($nilai)
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }

    private function getDeskripsi($nilai, $config)
    {
        if ($nilai >= 90) return $config->deskripsi_sangat_baik ?? 'Sangat baik';
        if ($nilai >= 80) return $config->deskripsi_baik ?? 'Baik';
        if ($nilai >= 70) return $config->deskripsi_cukup ?? 'Cukup';
        return $config->deskripsi_kurang ?? 'Kurang';
    }

    public function show(Raport $raport)
    {
        $raport->load(['siswa', 'kelas', 'nilai.mapel']);
        $config = RaportConfig::getConfig();
        return view('raport.show', compact('raport', 'config'));
    }

    public function edit(Raport $raport)
    {
        $this->checkCanEdit();
        
        $raport->load(['siswa', 'kelas', 'nilai.mapel']);
        $mapels = Mapel::all();
        return view('raport.edit', compact('raport', 'mapels'));
    }

    public function update(Request $request, Raport $raport)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string',
            'tanggal_raport' => 'required|date',
            'catatan_wali_kelas' => 'nullable|string',
            'saran' => 'nullable|string',
            'nilai' => 'nullable|array',
        ]);

        $raport->update($request->only([
            'semester',
            'tahun_ajaran',
            'tanggal_raport',
            'catatan_wali_kelas',
            'saran'
        ]));

        // Update nilai per mapel
        if ($request->has('nilai')) {
            foreach ($request->nilai as $mapelId => $data) {
                $raportNilai = RaportNilai::where('raport_id', $raport->id)
                    ->where('mapel_id', $mapelId)
                    ->first();

                if ($raportNilai) {
                    $raportNilai->update([
                        'nilai_uts' => $data['nilai_uts'] ?? null,
                        'nilai_uas' => $data['nilai_uas'] ?? null,
                    ]);

                    // Recalculate nilai akhir
                    $config = RaportConfig::getConfig();
                    $nilaiAkhir = $this->recalculateNilaiAkhir($raportNilai, $config);
                    $predikat = $this->getPredikat($nilaiAkhir);
                    $deskripsi = $this->getDeskripsi($nilaiAkhir, $config);

                    $raportNilai->update([
                        'nilai_akhir' => $nilaiAkhir,
                        'predikat' => $predikat,
                        'deskripsi_nilai' => $deskripsi,
                    ]);
                }
            }
        }

        return redirect()->route('raport.index')
            ->with('success', 'Raport berhasil diupdate.');
    }

    private function recalculateNilaiAkhir($raportNilai, $config)
    {
        $nilaiAkhir = 0;
        $totalBobot = 0;

        if ($raportNilai->nilai_tugas !== null) {
            $nilaiAkhir += ((float)$raportNilai->nilai_tugas * (float)$config->bobot_tugas / 100);
            $totalBobot += (float)$config->bobot_tugas;
        }
        if ($raportNilai->nilai_ulangan !== null) {
            $nilaiAkhir += ((float)$raportNilai->nilai_ulangan * (float)$config->bobot_ulangan / 100);
            $totalBobot += (float)$config->bobot_ulangan;
        }
        if ($raportNilai->nilai_praktik !== null) {
            $nilaiAkhir += ((float)$raportNilai->nilai_praktik * (float)$config->bobot_praktik / 100);
            $totalBobot += (float)$config->bobot_praktik;
        }
        if ($raportNilai->nilai_uts !== null) {
            $nilaiAkhir += ((float)$raportNilai->nilai_uts * (float)$config->bobot_uts / 100);
            $totalBobot += (float)$config->bobot_uts;
        }
        if ($raportNilai->nilai_uas !== null) {
            $nilaiAkhir += ((float)$raportNilai->nilai_uas * (float)$config->bobot_uas / 100);
            $totalBobot += (float)$config->bobot_uas;
        }

        if ($totalBobot > 0 && $totalBobot < 100) {
            $nilaiAkhir = ($nilaiAkhir / $totalBobot) * 100;
        }

        return $nilaiAkhir;
    }

    public function destroy(Raport $raport)
    {
        $this->checkCanEdit();
        
        $raport->delete();
        return redirect()->route('raport.index')
            ->with('success', 'Raport berhasil dihapus.');
    }

    public function cetak(Raport $raport)
    {
        $raport->load(['siswa', 'kelas.waliKelas', 'nilai.mapel']);
        $config = RaportConfig::getConfig();

        // Load kop surat sebagai base64
        $kopSuratBase64 = null;
        $kopSuratMime = null;
        if (file_exists(public_path('images/kop-surat/kop-surat.png'))) {
            $kopSuratPath = public_path('images/kop-surat/kop-surat.png');
            $kopSuratBase64 = base64_encode(file_get_contents($kopSuratPath));
            $kopSuratMime = 'image/png';
        } elseif (file_exists(public_path('images/kop-surat/kop-surat.jpg'))) {
            $kopSuratPath = public_path('images/kop-surat/kop-surat.jpg');
            $kopSuratBase64 = base64_encode(file_get_contents($kopSuratPath));
            $kopSuratMime = 'image/jpeg';
        } elseif (file_exists(public_path('images/kop-surat/kop-surat.PNG'))) {
            $kopSuratPath = public_path('images/kop-surat/kop-surat.PNG');
            $kopSuratBase64 = base64_encode(file_get_contents($kopSuratPath));
            $kopSuratMime = 'image/png';
        }

        $pdf = Pdf::loadView('raport.cetak', compact('raport', 'config', 'kopSuratBase64', 'kopSuratMime'));
        return $pdf->download('raport-' . $raport->siswa->nama . '-' . $raport->semester . '.pdf');
    }
}
