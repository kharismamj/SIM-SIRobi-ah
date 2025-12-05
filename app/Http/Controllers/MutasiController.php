<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use App\Models\Mutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class MutasiController extends Controller
{
    public function index()
    {
        $this->checkCanEdit();
        
        // Ambil semua mutasi dengan relasi siswa dan kelas
        $mutasis = Mutasi::with(['siswa', 'kelasTerakhir'])
            ->latest('tanggal_mutasi')
            ->get();
        
        return view('mutasi.index', compact('mutasis'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        return view('mutasi.create');
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $rules = [
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_mutasi' => 'required|in:Mutasi Keluar,Mutasi Pindah',
            'tanggal_mutasi' => 'required|date',
            'sekolah_tujuan' => 'required|string',
            'alasan_pindah' => 'required|string',
            'keterangan_mutasi' => 'nullable|string',
        ];
        
        // Jika alasan pindah adalah "Lainnya", keterangan_mutasi wajib diisi
        if ($request->alasan_pindah === 'Lainnya') {
            $rules['keterangan_mutasi'] = 'required|string';
        }
        
        $request->validate($rules);

        $siswa = Siswa::with('kelas')->findOrFail($request->siswa_id);
        
        // Simpan kelas terakhir sebelum di-set null
        $kelasTerakhirId = $siswa->kelas_id;
        
        // Jika alasan pindah adalah "Lainnya", gunakan keterangan_mutasi sebagai alasan
        $alasanPindah = $request->alasan_pindah;
        $keteranganMutasi = null;
        
        if ($alasanPindah === 'Lainnya' && $request->keterangan_mutasi) {
            $alasanPindah = $request->keterangan_mutasi;
            $keteranganMutasi = $request->keterangan_mutasi; // Simpan juga di keterangan untuk referensi
        }
        
        // Gunakan database transaction untuk memastikan konsistensi data
        DB::beginTransaction();
        try {
            // Simpan data mutasi ke tabel mutasi
            $mutasi = Mutasi::create([
                'siswa_id' => $siswa->id,
                'jenis_mutasi' => $request->jenis_mutasi,
                'tanggal_mutasi' => $request->tanggal_mutasi,
                'sekolah_tujuan' => $request->sekolah_tujuan,
                'alasan_pindah' => $alasanPindah,
                'keterangan_mutasi' => $keteranganMutasi,
                'kelas_terakhir_id' => $kelasTerakhirId,
                'created_by' => Auth::id(),
            ]);
            
            // Update siswa: hapus kelas_id karena sudah tidak aktif
            $siswa->update([
                'kelas_id' => null,
            ]);
            
            DB::commit();
            
            return redirect()->route('mutasi.index')
                ->with('success', 'Data mutasi siswa berhasil disimpan.')
                ->with('mutasi_id', $mutasi->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data mutasi: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $this->checkCanEdit();
        
        $mutasi = Mutasi::with(['siswa', 'kelasTerakhir'])->findOrFail($id);
        return view('mutasi.show', compact('mutasi'));
    }

    public function destroy($id)
    {
        $this->checkCanEdit();
        
        $mutasi = Mutasi::with('siswa')->findOrFail($id);
        
        // Cek apakah mutasi sudah lebih dari seminggu
        $tanggalMutasi = \Carbon\Carbon::parse($mutasi->tanggal_mutasi);
        $selisihHari = $tanggalMutasi->diffInDays(now());
        
        if ($selisihHari > 7) {
            return redirect()->route('mutasi.index')
                ->with('error', 'Mutasi tidak dapat dibatalkan karena sudah lebih dari 7 hari sejak tanggal mutasi.');
        }
        
        // Gunakan database transaction
        DB::beginTransaction();
        try {
            // Kembalikan kelas_id siswa dari kelas_terakhir_id
            $mutasi->siswa->update([
                'kelas_id' => $mutasi->kelas_terakhir_id,
            ]);
            
            // Hapus data mutasi
            $mutasi->delete();
            
            DB::commit();
            
            return redirect()->route('mutasi.index')
                ->with('success', 'Data mutasi berhasil dibatalkan. Siswa dikembalikan ke kelas sebelumnya.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membatalkan mutasi: ' . $e->getMessage());
        }
    }

    public function cetakSurat($id)
    {
        $this->checkCanEdit();
        
        $mutasi = Mutasi::with(['siswa', 'kelasTerakhir'])->findOrFail($id);
        $siswa = $mutasi->siswa;
        
        // Ambil kepala madrasah dengan relasi guru untuk mendapatkan NIPY
        $kepalaMadrasah = User::with('guru')->where('role', 'Kepala Madrasah')->first();
        $namaKepalaMadrasah = $kepalaMadrasah ? $kepalaMadrasah->name : 'Kepala Madrasah';
        $nipyKepalaMadrasah = $kepalaMadrasah && $kepalaMadrasah->guru ? $kepalaMadrasah->guru->nipy : null;
        
        // Tanggal cetak surat (tanggal saat ini)
        $tanggalCetak = \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y');
        
        // Tahun pelajaran berdasarkan tanggal mutasi atau tahun saat ini
        $tahunMutasi = $mutasi->tanggal_mutasi ? \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('Y') : date('Y');
        $tahunPelajaran = $tahunMutasi . ' / ' . ($tahunMutasi + 1);
        
        // Ambil kelas terakhir dari mutasi (menggunakan relasi)
        $kelasTerakhir = $mutasi->kelasTerakhir ? $mutasi->kelasTerakhir->nama_kelas : '-';
        
        // Format TTL
        $ttl = '';
        if ($siswa->tempat_lahir && $siswa->tanggal_lahir) {
            $ttl = $siswa->tempat_lahir . ', ' . \Carbon\Carbon::parse($siswa->tanggal_lahir)->locale('id')->translatedFormat('d F Y');
        } elseif ($siswa->tempat_lahir) {
            $ttl = $siswa->tempat_lahir;
        } elseif ($siswa->tanggal_lahir) {
            $ttl = \Carbon\Carbon::parse($siswa->tanggal_lahir)->locale('id')->translatedFormat('d F Y');
        } else {
            $ttl = '-';
        }
        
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
        
        $pdf = Pdf::loadView('mutasi.surat-keterangan', compact(
            'siswa',
            'mutasi',
            'namaKepalaMadrasah', 
            'nipyKepalaMadrasah',
            'tanggalCetak',
            'tahunPelajaran',
            'kopSuratBase64',
            'kopSuratMime',
            'kelasTerakhir',
            'ttl'
        ));
        
        return $pdf->download('surat-keterangan-mutasi-' . $siswa->nama . '-' . date('Y-m-d') . '.pdf');
    }
}
