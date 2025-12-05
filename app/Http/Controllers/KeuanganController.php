<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\KonfigurasiPembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class KeuanganController extends Controller
{
    public function __construct()
    {
        // Hanya Administrator dan Bendahara yang bisa akses keuangan
        $this->middleware(function ($request, $next) {
            if (!Auth::check()) {
                abort(403, 'Unauthorized');
            }
            
            $user = Auth::user();
            $allowedRoles = ['Administrator', 'Bendahara'];
            
            if (!in_array($user->role, $allowedRoles)) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }
            
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $query = Keuangan::with('siswa')->latest();
        
        // Filter by tipe
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        
        // Filter by tanggal
        if ($request->filled('tanggal_awal')) {
            $query->where('tanggal', '>=', $request->tanggal_awal);
        }
        
        if ($request->filled('tanggal_akhir')) {
            $query->where('tanggal', '<=', $request->tanggal_akhir);
        }
        
        $keuangans = $query->get();
        
        // Hitung total
        $totalPemasukan = Keuangan::where('tipe', 'Pemasukan')
            ->when($request->filled('tanggal_awal'), function($q) use ($request) {
                $q->where('tanggal', '>=', $request->tanggal_awal);
            })
            ->when($request->filled('tanggal_akhir'), function($q) use ($request) {
                $q->where('tanggal', '<=', $request->tanggal_akhir);
            })
            ->sum('jumlah');
            
        $totalPengeluaran = Keuangan::where('tipe', 'Pengeluaran')
            ->when($request->filled('tanggal_awal'), function($q) use ($request) {
                $q->where('tanggal', '>=', $request->tanggal_awal);
            })
            ->when($request->filled('tanggal_akhir'), function($q) use ($request) {
                $q->where('tanggal', '<=', $request->tanggal_akhir);
            })
            ->sum('jumlah');
        
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        // Hitung jumlah santri yang menunggak pembayaran
        $tunggakanSyahriyyah = $this->hitungTunggakan('Syahriyyah');
        $tunggakanDaftarUlang = $this->hitungTunggakan('Daftar Ulang');
        $tunggakanBiayaLain = $this->hitungTunggakan('Biaya Lain');
        
        return view('keuangan.index', compact(
            'keuangans', 
            'totalPemasukan', 
            'totalPengeluaran', 
            'saldo',
            'tunggakanSyahriyyah',
            'tunggakanDaftarUlang',
            'tunggakanBiayaLain'
        ));
    }

    public function detailTunggakan($jenis)
    {
        if (!in_array($jenis, ['Syahriyyah', 'Daftar Ulang', 'Biaya Lain'])) {
            abort(404);
        }

        $siswas = Siswa::whereNotNull('kelas_id')->with('kelas')->get();
        $detailTunggakan = [];

        foreach ($siswas as $siswa) {
            $konfigurasi = KonfigurasiPembayaran::where('kelas_id', $siswa->kelas_id)
                ->where('jenis_pembayaran', $jenis)
                ->first();

            if ($konfigurasi) {
                if ($jenis == 'Syahriyyah') {
                    // Hitung tunggakan per bulan dari tanggal diterima siswa
                    $tahunSekarang = date('Y');
                    $bulanSekarang = (int)date('m');
                    $tunggakanBulan = [];

                    // Tentukan bulan mulai perhitungan berdasarkan tanggal diterima
                    if ($siswa->tanggal_diterima) {
                        $tanggalDiterima = \Carbon\Carbon::parse($siswa->tanggal_diterima);
                        $tahunDiterima = (int)$tanggalDiterima->format('Y');
                        $bulanDiterima = (int)$tanggalDiterima->format('m');
                        
                        // Jika diterima sebelum Juli, mulai dari Juli tahun diterima
                        // Jika diterima setelah Juli, mulai dari bulan diterima
                        if ($bulanDiterima < 7) {
                            $bulanMulai = 7;
                            $tahunMulai = $tahunDiterima;
                        } else {
                            $bulanMulai = $bulanDiterima;
                            $tahunMulai = $tahunDiterima;
                        }
                    } else {
                        // Fallback: jika tidak ada tanggal diterima, mulai dari Juli tahun sekarang atau tahun lalu
                        if ($bulanSekarang >= 7) {
                            $bulanMulai = 7;
                            $tahunMulai = $tahunSekarang;
                        } else {
                            $bulanMulai = 7;
                            $tahunMulai = $tahunSekarang - 1;
                        }
                    }
                    
                    // Generate daftar bulan yang perlu dicek dari tanggal diterima sampai bulan berjalan
                    $bulanYangDicek = [];
                    $currentYear = $tahunMulai;
                    $currentMonth = $bulanMulai;
                    
                    while (true) {
                        // Jika sudah melewati bulan sekarang di tahun sekarang, stop
                        if ($currentYear > $tahunSekarang || ($currentYear == $tahunSekarang && $currentMonth > $bulanSekarang)) {
                            break;
                        }
                        
                        $bulanYangDicek[] = [
                            'bulan' => $currentMonth,
                            'tahun' => $currentYear
                        ];
                        
                        // Increment bulan
                        $currentMonth++;
                        if ($currentMonth > 12) {
                            $currentMonth = 1;
                            $currentYear++;
                        }
                    }
                    
                    // Loop melalui semua bulan yang perlu dicek
                    foreach ($bulanYangDicek as $item) {
                        $bulan = $item['bulan'];
                        $tahun = $item['tahun'];
                        $namaBulan = \Carbon\Carbon::create($tahun, $bulan, 1)->locale('id')->translatedFormat('F');
                        $namaBulanTahun = $namaBulan . ' ' . $tahun;
                        
                        // Cari pembayaran yang keterangannya mengandung nama bulan tersebut
                        $dibayar = Keuangan::where('siswa_id', $siswa->id)
                            ->where('jenis', 'Syahriyyah')
                            ->where('status', 'Lunas')
                            ->where(function($query) use ($namaBulan, $tahun) {
                                $query->whereRaw('LOWER(keterangan) LIKE ?', ['%' . strtolower($namaBulan) . '%'])
                                      ->whereRaw('keterangan LIKE ?', ['%' . $tahun . '%']);
                            })
                            ->sum('jumlah');

                        // Jika tidak ada pembayaran berdasarkan keterangan, cek berdasarkan tanggal
                        if ($dibayar == 0) {
                            $tanggalAwal = date("{$tahun}-{$bulan}-01");
                            $tanggalAkhir = date("{$tahun}-{$bulan}-t");
                            
                            $dibayar = Keuangan::where('siswa_id', $siswa->id)
                                ->where('jenis', 'Syahriyyah')
                                ->where('status', 'Lunas')
                                ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
                                ->sum('jumlah');
                        }

                        if ($dibayar < $konfigurasi->nominal) {
                            $sisa = $konfigurasi->nominal - $dibayar;
                            $tunggakanBulan[] = [
                                'bulan' => $bulan,
                                'tahun' => $tahun,
                                'nama_bulan' => $namaBulanTahun,
                                'nominal' => $konfigurasi->nominal,
                                'dibayar' => $dibayar,
                                'sisa' => $sisa
                            ];
                        }
                    }

                    if (count($tunggakanBulan) > 0) {
                        $totalTunggakan = array_sum(array_column($tunggakanBulan, 'sisa'));
                        $detailTunggakan[] = [
                            'siswa' => $siswa,
                            'tunggakan' => $tunggakanBulan,
                            'total' => $totalTunggakan
                        ];
                    }
                } elseif ($jenis == 'Daftar Ulang') {
                    // Untuk Daftar Ulang, hitung per tahun
                    $tahunSekarang = date('Y');
                    $tunggakanTahun = [];

                    for ($tahun = $tahunSekarang - 1; $tahun <= $tahunSekarang; $tahun++) {
                        $konfigurasiTahun = KonfigurasiPembayaran::where('kelas_id', $siswa->kelas_id)
                            ->where('jenis_pembayaran', 'Daftar Ulang')
                            ->where('tahun', $tahun)
                            ->first();

                        if ($konfigurasiTahun) {
                            $dibayar = Keuangan::where('siswa_id', $siswa->id)
                                ->where('jenis', 'Daftar Ulang')
                                ->whereYear('tanggal', $tahun)
                                ->sum('jumlah');

                            if ($dibayar < $konfigurasiTahun->nominal) {
                                $sisa = $konfigurasiTahun->nominal - $dibayar;
                                $tunggakanTahun[] = [
                                    'tahun' => $tahun,
                                    'nominal' => $konfigurasiTahun->nominal,
                                    'dibayar' => $dibayar,
                                    'sisa' => $sisa
                                ];
                            }
                        }
                    }

                    if (count($tunggakanTahun) > 0) {
                        $totalTunggakan = array_sum(array_column($tunggakanTahun, 'sisa'));
                        $detailTunggakan[] = [
                            'siswa' => $siswa,
                            'tunggakan' => $tunggakanTahun,
                            'total' => $totalTunggakan
                        ];
                    }
                } else {
                    // Untuk Biaya Lain
                    $totalDibayar = Keuangan::where('siswa_id', $siswa->id)
                        ->where('jenis', $jenis)
                        ->where('status', 'Lunas')
                        ->sum('jumlah');

                    if ($totalDibayar < $konfigurasi->nominal) {
                        $sisa = $konfigurasi->nominal - $totalDibayar;
                        $detailTunggakan[] = [
                            'siswa' => $siswa,
                            'tunggakan' => [['sisa' => $sisa, 'nominal' => $konfigurasi->nominal, 'dibayar' => $totalDibayar]],
                            'total' => $sisa
                        ];
                    }
                }
            }
        }

        return view('keuangan.detail-tunggakan', compact('detailTunggakan', 'jenis'));
    }

    private function hitungTunggakan($jenisPembayaran)
    {
        // Ambil semua siswa yang memiliki kelas
        $siswas = Siswa::whereNotNull('kelas_id')->with('kelas')->get();
        $count = 0;

        foreach ($siswas as $siswa) {
            $isTunggak = false;
            
            // Cek apakah ada konfigurasi untuk kelas dan jenis pembayaran ini
            $konfigurasi = KonfigurasiPembayaran::where('kelas_id', $siswa->kelas_id)
                ->where('jenis_pembayaran', $jenisPembayaran)
                ->first();

            if ($konfigurasi) {
                if ($jenisPembayaran == 'Syahriyyah') {
                    // Untuk Syahriyyah, hitung per bulan dari Juli sampai bulan berjalan
                    $tahunSekarang = date('Y');
                    $bulanSekarang = (int)date('m');
                    $adaTunggakan = false;
                    
                    // Tentukan bulan mulai perhitungan berdasarkan tanggal diterima
                    if ($siswa->tanggal_diterima) {
                        $tanggalDiterima = \Carbon\Carbon::parse($siswa->tanggal_diterima);
                        $tahunDiterima = (int)$tanggalDiterima->format('Y');
                        $bulanDiterima = (int)$tanggalDiterima->format('m');
                        
                        // Jika diterima sebelum Juli, mulai dari Juli tahun diterima
                        // Jika diterima setelah Juli, mulai dari bulan diterima
                        if ($bulanDiterima < 7) {
                            $bulanMulai = 7;
                            $tahunMulai = $tahunDiterima;
                        } else {
                            $bulanMulai = $bulanDiterima;
                            $tahunMulai = $tahunDiterima;
                        }
                    } else {
                        // Fallback: jika tidak ada tanggal diterima, mulai dari Juli tahun sekarang atau tahun lalu
                        if ($bulanSekarang >= 7) {
                            $bulanMulai = 7;
                            $tahunMulai = $tahunSekarang;
                        } else {
                            $bulanMulai = 7;
                            $tahunMulai = $tahunSekarang - 1;
                        }
                    }
                    
                    // Generate daftar bulan yang perlu dicek dari tanggal diterima sampai bulan berjalan
                    $currentYear = $tahunMulai;
                    $currentMonth = $bulanMulai;
                    
                    while (true) {
                        // Jika sudah melewati bulan sekarang di tahun sekarang, stop
                        if ($currentYear > $tahunSekarang || ($currentYear == $tahunSekarang && $currentMonth > $bulanSekarang)) {
                            break;
                        }
                        
                        $namaBulan = \Carbon\Carbon::create($currentYear, $currentMonth, 1)->locale('id')->translatedFormat('F');
                        
                        $dibayar = Keuangan::where('siswa_id', $siswa->id)
                            ->where('jenis', 'Syahriyyah')
                            ->where('status', 'Lunas')
                            ->where(function($query) use ($namaBulan, $currentYear) {
                                $query->whereRaw('LOWER(keterangan) LIKE ?', ['%' . strtolower($namaBulan) . '%'])
                                      ->whereRaw('keterangan LIKE ?', ['%' . $currentYear . '%']);
                            })
                            ->sum('jumlah');

                        if ($dibayar == 0) {
                            $tanggalAwal = date("{$currentYear}-{$currentMonth}-01");
                            $tanggalAkhir = date("{$currentYear}-{$currentMonth}-t");
                            
                            $dibayar = Keuangan::where('siswa_id', $siswa->id)
                                ->where('jenis', 'Syahriyyah')
                                ->where('status', 'Lunas')
                                ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
                                ->sum('jumlah');
                        }
                        
                        if ($dibayar < $konfigurasi->nominal) {
                            $adaTunggakan = true;
                            break;
                        }
                        
                        // Increment bulan
                        $currentMonth++;
                        if ($currentMonth > 12) {
                            $currentMonth = 1;
                            $currentYear++;
                        }
                    }
                    
                    if ($adaTunggakan) {
                        $isTunggak = true;
                    }
                } else {
                    // Untuk jenis pembayaran lain (Daftar Ulang, Biaya Lain), hitung total
                    $totalDibayar = Keuangan::where('siswa_id', $siswa->id)
                        ->where('jenis', $jenisPembayaran)
                        ->where('status', 'Lunas')
                        ->sum('jumlah');

                    // Jika belum mencapai nominal yang ditentukan, dianggap menunggak
                    if ($totalDibayar < $konfigurasi->nominal) {
                        $isTunggak = true;
                    }
                }
            } else {
                // Jika tidak ada konfigurasi, cek apakah ada pembayaran dengan status belum lunas atau cicilan
                $belumLunas = Keuangan::where('siswa_id', $siswa->id)
                    ->where('jenis', $jenisPembayaran)
                    ->whereIn('status', ['Belum Lunas', 'Cicilan'])
                    ->exists();

                if ($belumLunas) {
                    $isTunggak = true;
                }
            }

            if ($isTunggak) {
                $count++;
            }
        }

        return $count;
    }

    public function create()
    {
        $siswas = Siswa::all();
        return view('keuangan.create', compact('siswas'));
    }

    public function pembayaranSyahriyyah()
    {
        return view('keuangan.pembayaran-syahriyyah');
    }

    public function pembayaranDaftarUlang()
    {
        return view('keuangan.pembayaran-daftar-ulang');
    }

    public function getSiswaByNama(Request $request)
    {
        $query = $request->get('q', '');
        $siswaId = $request->get('id', null);
        
        if ($siswaId) {
            // Jika ada ID, ambil siswa berdasarkan ID
            $siswa = Siswa::with('kelas')->find($siswaId);
            if ($siswa) {
                return response()->json([[
                    'id' => $siswa->id,
                    'nama' => $siswa->nama,
                    'nisn' => $siswa->nisn,
                    'kelas' => $siswa->kelas ? $siswa->kelas->nama_kelas : '-',
                    'kelas_id' => $siswa->kelas_id
                ]]);
            }
            return response()->json([]);
        }
        
        $siswas = Siswa::with('kelas')
            ->where(function($q) use ($query) {
                $q->where('nama', 'like', '%' . $query . '%')
                  ->orWhere('nisn', 'like', '%' . $query . '%');
            })
            ->limit(10)
            ->get();
        
        return response()->json($siswas->map(function($siswa) {
            return [
                'id' => $siswa->id,
                'nama' => $siswa->nama,
                'nisn' => $siswa->nisn,
                'kelas' => $siswa->kelas ? $siswa->kelas->nama_kelas : '-',
                'kelas_id' => $siswa->kelas_id
            ];
        }));
    }

    public function getTunggakanSyahriyyah($siswaId)
    {
        $siswa = Siswa::with('kelas')->findOrFail($siswaId);
        
        if (!$siswa->kelas_id) {
            return response()->json(['tunggakan' => [], 'total' => 0]);
        }

        $konfigurasi = KonfigurasiPembayaran::where('kelas_id', $siswa->kelas_id)
            ->where('jenis_pembayaran', 'Syahriyyah')
            ->first();

        if (!$konfigurasi) {
            return response()->json(['tunggakan' => [], 'total' => 0]);
        }

        // Hitung dari tanggal diterima siswa sampai bulan berjalan
        $tahunSekarang = date('Y');
        $bulanSekarang = (int)date('m');
        
        // Tentukan bulan mulai perhitungan
        if ($siswa->tanggal_diterima) {
            $tanggalDiterima = \Carbon\Carbon::parse($siswa->tanggal_diterima);
            $tahunDiterima = (int)$tanggalDiterima->format('Y');
            $bulanDiterima = (int)$tanggalDiterima->format('m');
            
            // Jika diterima sebelum Juli, mulai dari Juli tahun diterima
            // Jika diterima setelah Juli, mulai dari bulan diterima
            if ($bulanDiterima < 7) {
                $bulanMulai = 7;
                $tahunMulai = $tahunDiterima;
            } else {
                $bulanMulai = $bulanDiterima;
                $tahunMulai = $tahunDiterima;
            }
        } else {
            // Fallback: jika tidak ada tanggal diterima, mulai dari Juli tahun sekarang atau tahun lalu
            if ($bulanSekarang >= 7) {
                $bulanMulai = 7;
                $tahunMulai = $tahunSekarang;
            } else {
                $bulanMulai = 7;
                $tahunMulai = $tahunSekarang - 1;
            }
        }
        
        $tunggakan = [];
        $totalTunggakan = 0;
        
        // Generate daftar bulan yang perlu dicek dari tanggal diterima sampai bulan berjalan
        $bulanYangDicek = [];
        $currentYear = $tahunMulai;
        $currentMonth = $bulanMulai;
        
        while (true) {
            // Jika sudah melewati bulan sekarang di tahun sekarang, stop
            if ($currentYear > $tahunSekarang || ($currentYear == $tahunSekarang && $currentMonth > $bulanSekarang)) {
                break;
            }
            
            $bulanYangDicek[] = [
                'bulan' => $currentMonth,
                'tahun' => $currentYear
            ];
            
            // Increment bulan
            $currentMonth++;
            if ($currentMonth > 12) {
                $currentMonth = 1;
                $currentYear++;
            }
        }

        // Loop melalui semua bulan yang perlu dicek
        foreach ($bulanYangDicek as $item) {
            $bulan = $item['bulan'];
            $tahun = $item['tahun'];
            $namaBulan = \Carbon\Carbon::create($tahun, $bulan, 1)->locale('id')->translatedFormat('F');
            $namaBulanTahun = $namaBulan . ' ' . $tahun;
            
            // Cari pembayaran yang keterangannya mengandung nama bulan tersebut
            $dibayar = Keuangan::where('siswa_id', $siswaId)
                ->where('jenis', 'Syahriyyah')
                ->where('status', 'Lunas')
                ->where(function($query) use ($namaBulan, $tahun) {
                    $query->whereRaw('LOWER(keterangan) LIKE ?', ['%' . strtolower($namaBulan) . '%'])
                          ->whereRaw('keterangan LIKE ?', ['%' . $tahun . '%']);
                })
                ->sum('jumlah');

            // Jika tidak ada pembayaran berdasarkan keterangan, cek berdasarkan tanggal
            if ($dibayar == 0) {
                $tanggalAwal = date("{$tahun}-{$bulan}-01");
                $tanggalAkhir = date("{$tahun}-{$bulan}-t");
                
                $dibayar = Keuangan::where('siswa_id', $siswaId)
                    ->where('jenis', 'Syahriyyah')
                    ->where('status', 'Lunas')
                    ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
                    ->sum('jumlah');
            }

            if ($dibayar < $konfigurasi->nominal) {
                $sisa = $konfigurasi->nominal - $dibayar;
                $tunggakan[] = [
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'nama_bulan' => $namaBulanTahun,
                    'nominal' => $konfigurasi->nominal,
                    'dibayar' => $dibayar,
                    'sisa' => $sisa
                ];
                $totalTunggakan += $sisa;
            }
        }

        return response()->json([
            'tunggakan' => $tunggakan,
            'total' => $totalTunggakan,
            'nominal_per_bulan' => $konfigurasi->nominal
        ]);
    }

    public function getTunggakanDaftarUlang($siswaId)
    {
        $siswa = Siswa::with('kelas')->findOrFail($siswaId);
        
        if (!$siswa->kelas_id) {
            return response()->json(['tunggakan' => [], 'total' => 0]);
        }

        $tahunSekarang = date('Y');
        $tunggakan = [];
        $totalTunggakan = 0;

        // Cek untuk tahun ajaran sekarang dan tahun sebelumnya
        for ($tahun = $tahunSekarang - 1; $tahun <= $tahunSekarang; $tahun++) {
            $konfigurasi = KonfigurasiPembayaran::where('kelas_id', $siswa->kelas_id)
                ->where('jenis_pembayaran', 'Daftar Ulang')
                ->where('tahun', $tahun)
                ->first();

            if ($konfigurasi) {
                $dibayar = Keuangan::where('siswa_id', $siswaId)
                    ->where('jenis', 'Daftar Ulang')
                    ->whereYear('tanggal', $tahun)
                    ->sum('jumlah');

                if ($dibayar < $konfigurasi->nominal) {
                    $sisa = $konfigurasi->nominal - $dibayar;
                    $tunggakan[] = [
                        'tahun' => $tahun,
                        'nominal' => $konfigurasi->nominal,
                        'dibayar' => $dibayar,
                        'sisa' => $sisa
                    ];
                    $totalTunggakan += $sisa;
                }
            }
        }

        return response()->json([
            'tunggakan' => $tunggakan,
            'total' => $totalTunggakan
        ]);
    }

    public function storePembayaranKhusus(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis' => 'required|in:Syahriyyah,Daftar Ulang',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2020|max:2100',
            'keterangan' => 'nullable|string',
        ]);

        $data = [
            'tipe' => 'Pemasukan',
            'kategori' => 'Pembayaran ' . $request->jenis,
            'jenis' => $request->jenis,
            'siswa_id' => $request->siswa_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'status' => 'Lunas',
            'keterangan' => $request->keterangan ?? ($request->jenis == 'Syahriyyah' 
                ? 'Pembayaran Syahriyyah ' . ($request->bulan ? \Carbon\Carbon::create(date('Y'), $request->bulan, 1)->locale('id')->translatedFormat('F Y') : '')
                : 'Pembayaran Daftar Ulang Tahun ' . ($request->tahun ?? date('Y')))
        ];

        Keuangan::create($data);

        $message = 'Pembayaran ' . $request->jenis . ' berhasil disimpan.';
        return redirect()->route('keuangan.index')
            ->with('success', $message);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:Pemasukan,Pengeluaran',
            'kategori' => 'nullable|string|max:255',
            'jenis' => 'nullable|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'status' => 'nullable|in:Lunas,Belum Lunas,Cicilan',
            'siswa_id' => 'nullable|exists:siswa,id',
        ]);

        Keuangan::create($request->all());

        $message = $request->tipe == 'Pemasukan' 
            ? 'Data pemasukan berhasil ditambahkan.' 
            : 'Data pengeluaran berhasil ditambahkan.';

        return redirect()->route('keuangan.index')
            ->with('success', $message);
    }

    public function show(Keuangan $keuangan)
    {
        $keuangan->load('siswa');
        return view('keuangan.show', compact('keuangan'));
    }

    public function edit(Keuangan $keuangan)
    {
        $siswas = Siswa::all();
        return view('keuangan.edit', compact('keuangan', 'siswas'));
    }

    public function update(Request $request, Keuangan $keuangan)
    {
        $request->validate([
            'tipe' => 'required|in:Pemasukan,Pengeluaran',
            'kategori' => 'nullable|string|max:255',
            'jenis' => 'nullable|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'status' => 'nullable|in:Lunas,Belum Lunas,Cicilan',
            'siswa_id' => 'nullable|exists:siswa,id',
        ]);

        $keuangan->update($request->all());

        return redirect()->route('keuangan.index')
            ->with('success', 'Data keuangan berhasil diupdate.');
    }

    public function destroy(Keuangan $keuangan)
    {
        $keuangan->delete();

        return redirect()->route('keuangan.index')
            ->with('success', 'Data keuangan berhasil dihapus.');
    }

    public function preview(Request $request)
    {
        $query = Keuangan::with('siswa')->latest();
        
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        
        if ($request->filled('tanggal_awal')) {
            $query->where('tanggal', '>=', $request->tanggal_awal);
        }
        
        if ($request->filled('tanggal_akhir')) {
            $query->where('tanggal', '<=', $request->tanggal_akhir);
        }
        
        $keuangans = $query->get();
        
        $totalPemasukan = $keuangans->where('tipe', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = $keuangans->where('tipe', 'Pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        // Gunakan tanggal dari request jika ada, jika tidak gunakan fallback dari data
        // Pastikan menggunakan tanggal yang diinput user, bukan dari data hasil query
        if ($request->filled('tanggal_awal')) {
            $tanggalAwal = $request->tanggal_awal;
        } else {
            $tanggalAwal = $keuangans->isNotEmpty() ? $keuangans->min('tanggal') : date('Y-m-d');
        }
        
        if ($request->filled('tanggal_akhir')) {
            $tanggalAkhir = $request->tanggal_akhir;
        } else {
            $tanggalAkhir = $keuangans->isNotEmpty() ? $keuangans->max('tanggal') : date('Y-m-d');
        }
        
        return view('keuangan.preview', compact('keuangans', 'totalPemasukan', 'totalPengeluaran', 'saldo', 'tanggalAwal', 'tanggalAkhir'));
    }

    public function laporan(Request $request)
    {
        $query = Keuangan::with('siswa')->latest();
        
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }
        
        if ($request->filled('tanggal_awal')) {
            $query->where('tanggal', '>=', $request->tanggal_awal);
        }
        
        if ($request->filled('tanggal_akhir')) {
            $query->where('tanggal', '<=', $request->tanggal_akhir);
        }
        
        $keuangans = $query->get();
        
        $totalPemasukan = $keuangans->where('tipe', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = $keuangans->where('tipe', 'Pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        // Gunakan tanggal dari request jika ada, jika tidak gunakan fallback dari data
        // Pastikan menggunakan tanggal yang diinput user, bukan dari data hasil query
        if ($request->filled('tanggal_awal')) {
            $tanggalAwal = $request->tanggal_awal;
        } else {
            $tanggalAwal = $keuangans->isNotEmpty() ? $keuangans->min('tanggal') : date('Y-m-d');
        }
        
        if ($request->filled('tanggal_akhir')) {
            $tanggalAkhir = $request->tanggal_akhir;
        } else {
            $tanggalAkhir = $keuangans->isNotEmpty() ? $keuangans->max('tanggal') : date('Y-m-d');
        }
        
        // Ambil nama bendahara (user dengan role Bendahara, atau fallback ke user yang login)
        $bendaharaUser = User::where('role', 'Bendahara')->first();
        if (!$bendaharaUser && Auth::user() && Auth::user()->role == 'Bendahara') {
            $bendaharaUser = Auth::user();
        }
        $bendahara = $bendaharaUser ? $bendaharaUser->name : (Auth::user() ? Auth::user()->name : 'Bendahara');
        
        // Ambil nama kepala madrasah
        $kepalaMadrasah = User::where('role', 'Kepala Madrasah')->first();
        $namaKepalaMadrasah = $kepalaMadrasah ? $kepalaMadrasah->name : 'Kepala Madrasah';
        
        // Nama tetap untuk yayasan
        $ketuaYayasan = 'Hj. Nur Aulia';
        $bendaharaYayasan = 'Hj. Heny Nuraeni';
        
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
        
        $pdf = Pdf::loadView('keuangan.laporan', compact(
            'keuangans', 
            'totalPemasukan', 
            'totalPengeluaran', 
            'saldo', 
            'tanggalAwal', 
            'tanggalAkhir',
            'bendahara',
            'namaKepalaMadrasah',
            'ketuaYayasan',
            'bendaharaYayasan',
            'kopSuratBase64',
            'kopSuratMime'
        ));
        
        return $pdf->download('laporan-keuangan-' . date('Y-m-d') . '.pdf');
    }
}





