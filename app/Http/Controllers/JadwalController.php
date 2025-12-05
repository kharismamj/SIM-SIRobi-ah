<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;
use App\Models\JadwalConfig;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['kelas', 'mapel', 'guru']);

        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter berdasarkan mapel
        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }

        // Filter berdasarkan guru
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        // Filter berdasarkan hari
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        $jadwals = $query->latest()->get();
        $kelas = Kelas::all();
        $mapels = Mapel::with('guru')->get();
        $gurus = Guru::where('status', 'Aktif')->get();
        $configs = JadwalConfig::all()->keyBy('hari');
        // Get all jadwals for timetable view (not paginated)
        $allJadwals = Jadwal::with(['kelas', 'mapel', 'guru'])->get();
        // Prepare configs for JavaScript (with proper time format)
        $configsForJs = JadwalConfig::all()->keyBy('hari')->map(function($config) {
            return [
                'hari' => $config->hari,
                'jam_mulai' => $config->jam_mulai ? (\Carbon\Carbon::parse($config->jam_mulai)->format('H:i:s')) : null,
                'durasi_jam_pelajaran' => $config->durasi_jam_pelajaran,
                'durasi_istirahat' => $config->durasi_istirahat,
                'jumlah_jam_perhari' => $config->jumlah_jam_perhari,
                'waktu_istirahat' => $config->waktu_istirahat ? (\Carbon\Carbon::parse($config->waktu_istirahat)->format('H:i:s')) : null,
                'durasi_tahfidz' => $config->durasi_tahfidz,
                'waktu_tahfidz' => $config->waktu_tahfidz ? (\Carbon\Carbon::parse($config->waktu_tahfidz)->format('H:i:s')) : null,
                'durasi_dhuha_tadarus' => $config->durasi_dhuha_tadarus,
                'waktu_dhuha_tadarus' => $config->waktu_dhuha_tadarus ? (\Carbon\Carbon::parse($config->waktu_dhuha_tadarus)->format('H:i:s')) : null,
                'aktif' => $config->aktif
            ];
        });
        return view('jadwal.index', compact('jadwals', 'kelas', 'mapels', 'gurus', 'configs', 'allJadwals', 'configsForJs'));
    }

    public function saveConfig(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'durasi_jam_pelajaran' => 'required|integer|min:1',
            'durasi_istirahat' => 'required|integer|min:0',
            'jumlah_jam_perhari' => 'required|integer|min:1|max:12',
            'waktu_istirahat' => 'nullable',
            'durasi_tahfidz' => 'nullable|integer|min:1',
            'waktu_tahfidz' => 'nullable',
            'durasi_dhuha_tadarus' => 'nullable|integer|min:1',
            'waktu_dhuha_tadarus' => 'nullable',
        ]);

        JadwalConfig::updateOrCreate(
            ['hari' => $request->hari],
            [
                'jam_mulai' => $request->jam_mulai,
                'durasi_jam_pelajaran' => $request->durasi_jam_pelajaran,
                'durasi_istirahat' => $request->durasi_istirahat,
                'jumlah_jam_perhari' => $request->jumlah_jam_perhari,
                'waktu_istirahat' => $request->waktu_istirahat,
                'durasi_tahfidz' => $request->durasi_tahfidz,
                'waktu_tahfidz' => $request->waktu_tahfidz,
                'durasi_dhuha_tadarus' => $request->durasi_dhuha_tadarus,
                'waktu_dhuha_tadarus' => $request->waktu_dhuha_tadarus,
                'aktif' => $request->has('aktif') ? true : false,
            ]
        );

        return redirect()->route('jadwal.index')
            ->with('success', 'Konfigurasi jadwal berhasil disimpan.');
    }

    public function copyConfig(Request $request)
    {
        $request->validate([
            'hari_sumber' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'hari_tujuan' => 'required|array',
            'hari_tujuan.*' => 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
        ]);

        $configSumber = JadwalConfig::where('hari', $request->hari_sumber)->first();

        if (!$configSumber) {
            return redirect()->route('jadwal.index')
                ->with('error', 'Konfigurasi hari sumber tidak ditemukan.');
        }

        foreach ($request->hari_tujuan as $hari) {
            if ($hari !== $request->hari_sumber) {
                JadwalConfig::updateOrCreate(
                    ['hari' => $hari],
                    [
                        'jam_mulai' => $configSumber->jam_mulai,
                        'durasi_jam_pelajaran' => $configSumber->durasi_jam_pelajaran,
                        'durasi_istirahat' => $configSumber->durasi_istirahat,
                        'jumlah_jam_perhari' => $configSumber->jumlah_jam_perhari,
                        'waktu_istirahat' => $configSumber->waktu_istirahat,
                        'durasi_tahfidz' => $configSumber->durasi_tahfidz,
                        'waktu_tahfidz' => $configSumber->waktu_tahfidz,
                        'durasi_dhuha_tadarus' => $configSumber->durasi_dhuha_tadarus,
                        'waktu_dhuha_tadarus' => $configSumber->waktu_dhuha_tadarus,
                        'aktif' => $configSumber->aktif,
                    ]
                );
            }
        }

        return redirect()->route('jadwal.index')
            ->with('success', 'Konfigurasi berhasil disalin.');
    }

    public function saveJadwalCell(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'hari' => 'required',
            'jam_ke' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'nullable|exists:mapel,id',
            'guru_id' => 'nullable|exists:guru,id',
            'waktu_mulai' => 'required',
        ]);

        $config = JadwalConfig::where('hari', $request->hari)->first();
        if (!$config) {
            return response()->json(['error' => 'Konfigurasi hari tidak ditemukan'], 404);
        }

        // Parse waktu mulai dari request (format H:i)
        $waktuMulai = \Carbon\Carbon::createFromFormat('H:i', $request->waktu_mulai);
        $durasiMenit = $config->durasi_jam_pelajaran;
        $waktuSelesai = $waktuMulai->copy()->addMinutes($durasiMenit);

        if ($request->mapel_id && $request->guru_id) {
            // Cek apakah sudah ada jadwal di slot ini
            $existingJadwal = Jadwal::where('hari', $request->hari)
                ->where('kelas_id', $request->kelas_id)
                ->where('jam_mulai', $waktuMulai->format('H:i:s'))
                ->first();

            if ($existingJadwal) {
                $existingJadwal->update([
                    'mapel_id' => $request->mapel_id,
                    'guru_id' => $request->guru_id,
                    'jam_selesai' => $waktuSelesai->format('H:i:s'),
                ]);
            } else {
                Jadwal::create([
                    'hari' => $request->hari,
                    'kelas_id' => $request->kelas_id,
                    'mapel_id' => $request->mapel_id,
                    'guru_id' => $request->guru_id,
                    'jam_mulai' => $waktuMulai->format('H:i:s'),
                    'jam_selesai' => $waktuSelesai->format('H:i:s'),
                ]);
            }
        } else {
            // Hapus jadwal jika mapel atau guru dikosongkan
            Jadwal::where('hari', $request->hari)
                ->where('kelas_id', $request->kelas_id)
                ->where('jam_mulai', $waktuMulai->format('H:i:s'))
                ->delete();
        }

        return response()->json(['success' => true]);
    }

    public function saveAllJadwal(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'jadwal' => 'required|array',
            'jadwal.*.hari' => 'required',
            'jadwal.*.kelas_id' => 'required|exists:kelas,id',
            'jadwal.*.mapel_id' => 'required|exists:mapel,id',
            'jadwal.*.guru_id' => 'required|exists:guru,id',
            'jadwal.*.waktu_mulai' => 'required',
        ]);

        $jadwalArray = $request->jadwal;
        $errors = [];
        $conflicts = [];

        // Validate conflicts: same teacher, different class, same day, same time
        for ($i = 0; $i < count($jadwalArray); $i++) {
            $j1 = $jadwalArray[$i];
            
            for ($j = $i + 1; $j < count($jadwalArray); $j++) {
                $j2 = $jadwalArray[$j];
                
                // Check if same teacher, different class, same day, same time
                if ($j1['guru_id'] == $j2['guru_id'] && 
                    $j1['kelas_id'] != $j2['kelas_id'] && 
                    $j1['hari'] === $j2['hari'] && 
                    $j1['waktu_mulai'] === $j2['waktu_mulai']) {
                    
                    $guru = Guru::find($j1['guru_id']);
                    $kelas1 = Kelas::find($j1['kelas_id']);
                    $kelas2 = Kelas::find($j2['kelas_id']);
                    
                    $conflicts[] = [
                        'guru' => $guru ? $guru->nama : 'Unknown',
                        'kelas1' => $kelas1 ? $kelas1->nama_kelas : 'Unknown',
                        'kelas2' => $kelas2 ? $kelas2->nama_kelas : 'Unknown',
                        'hari' => $j1['hari'],
                        'waktu' => $j1['waktu_mulai']
                    ];
                }
            }
        }

        // Also check conflicts with existing jadwal in database
        foreach ($jadwalArray as $newJadwal) {
            $existingConflicts = Jadwal::where('hari', $newJadwal['hari'])
                ->where('guru_id', $newJadwal['guru_id'])
                ->where('kelas_id', '!=', $newJadwal['kelas_id'])
                ->where('jam_mulai', $newJadwal['waktu_mulai'] . ':00')
                ->with(['guru', 'kelas'])
                ->get();
            
            foreach ($existingConflicts as $existing) {
                $newKelas = Kelas::find($newJadwal['kelas_id']);
                $conflicts[] = [
                    'guru' => $existing->guru ? $existing->guru->nama : 'Unknown',
                    'kelas1' => $existing->kelas ? $existing->kelas->nama_kelas : 'Unknown',
                    'kelas2' => $newKelas ? $newKelas->nama_kelas : 'Unknown',
                    'hari' => $newJadwal['hari'],
                    'waktu' => $newJadwal['waktu_mulai']
                ];
            }
        }

        if (count($conflicts) > 0) {
            $errorMsg = 'Ditemukan konflik jadwal:\n\n';
            foreach ($conflicts as $index => $conflict) {
                $errorMsg .= ($index + 1) . '. Guru ' . $conflict['guru'] . ' mengajar di kelas ' . 
                            $conflict['kelas1'] . ' dan ' . $conflict['kelas2'] . 
                            ' pada hari ' . $conflict['hari'] . ' pukul ' . $conflict['waktu'] . '\n';
            }
            
            return response()->json([
                'success' => false,
                'message' => $errorMsg,
                'conflicts' => $conflicts
            ], 422);
        }

        // If no conflicts, save all jadwal
        \DB::beginTransaction();
        try {
            foreach ($jadwalArray as $jadwalData) {
                $config = JadwalConfig::where('hari', $jadwalData['hari'])->first();
                if (!$config) {
                    throw new \Exception('Konfigurasi hari ' . $jadwalData['hari'] . ' tidak ditemukan.');
                }

                $waktuMulai = \Carbon\Carbon::createFromFormat('H:i', $jadwalData['waktu_mulai']);
                $durasiMenit = $config->durasi_jam_pelajaran;
                $waktuSelesai = $waktuMulai->copy()->addMinutes($durasiMenit);

                // Check if jadwal already exists
                $existingJadwal = Jadwal::where('hari', $jadwalData['hari'])
                    ->where('kelas_id', $jadwalData['kelas_id'])
                    ->where('jam_mulai', $waktuMulai->format('H:i:s'))
                    ->first();

                if ($existingJadwal) {
                    $existingJadwal->update([
                        'mapel_id' => $jadwalData['mapel_id'],
                        'guru_id' => $jadwalData['guru_id'],
                        'jam_selesai' => $waktuSelesai->format('H:i:s'),
                    ]);
                } else {
                    Jadwal::create([
                        'hari' => $jadwalData['hari'],
                        'kelas_id' => $jadwalData['kelas_id'],
                        'mapel_id' => $jadwalData['mapel_id'],
                        'guru_id' => $jadwalData['guru_id'],
                        'jam_mulai' => $waktuMulai->format('H:i:s'),
                        'jam_selesai' => $waktuSelesai->format('H:i:s'),
                    ]);
                }
            }

            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Jadwal berhasil disimpan.']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::all();
        $mapels = Mapel::with('guru')->get();
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('jadwal.create', compact('kelas', 'mapels', 'gurus'));
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapel,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        $jadwal->load(['kelas', 'mapel', 'guru']);
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::all();
        $mapels = Mapel::with('guru')->get();
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('jadwal.edit', compact('jadwal', 'kelas', 'mapels', 'gurus'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapel,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diupdate.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $this->checkCanEdit();
        
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    public function downloadPdf()
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $configs = JadwalConfig::all()->keyBy('hari');
        $allJadwals = Jadwal::with(['kelas', 'mapel', 'guru'])->get();
        $gurus = Guru::where('status', 'Aktif')->get()->keyBy('id');
        $mapels = Mapel::all()->keyBy('id');
        
        // Generate colors for each guru
        $colors = [
            '#FFE5E5', '#E5F3FF', '#E5FFE5', '#FFF5E5', '#F0E5FF',
            '#FFE5F0', '#E5FFFF', '#FFFFE5', '#F5E5FF', '#FFE5FF',
            '#E5FFE5', '#E5E5FF', '#FFE5E5', '#E5FFE5', '#FFF5E5'
        ];
        $guruColors = [];
        $colorIndex = 0;
        foreach ($gurus as $guru) {
            if (!isset($guruColors[$guru->id])) {
                $guruColors[$guru->id] = $colors[$colorIndex % count($colors)];
                $colorIndex++;
            }
        }
        
        $pdf = Pdf::loadView('jadwal.pdf', compact('kelas', 'configs', 'allJadwals', 'gurus', 'mapels', 'guruColors'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('jadwal-pelajaran.pdf');
    }
}
