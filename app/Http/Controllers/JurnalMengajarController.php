<?php

namespace App\Http\Controllers;

use App\Models\JurnalMengajar;
use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalMengajarController extends Controller
{
    /**
     * Display a listing of mapel yang diampu oleh guru yang login
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Jika admin, tampilkan semua mapel dengan filter
        if ($isAdmin) {
            $query = Mapel::with('guru');
            
            // Filter berdasarkan guru
            if ($request->filled('guru_id')) {
                $query->where('guru_id', $request->guru_id);
            }
            
            // Filter berdasarkan nama mapel
            if ($request->filled('nama_mapel')) {
                $query->where('nama_mapel', 'like', '%' . $request->nama_mapel . '%');
            }
            
            $mapels = $query->latest()->get();
            $gurus = \App\Models\Guru::where('status', 'Aktif')->get();
            
            return view('jurnal-mengajar.index-admin', compact('mapels', 'gurus'));
        }
        
        // Jika guru, hanya tampilkan mapel yang diampu
        if (!$user->guru_id) {
            abort(403, 'Akun Anda belum terhubung dengan data guru. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data guru di menu Manajemen User.');
        }

        // Ambil mapel yang diampu oleh guru
        $mapels = Mapel::where('guru_id', $user->guru_id)->get();
        $guru = $user->guru;

        return view('jurnal-mengajar.index', compact('mapels', 'guru'));
    }

    /**
     * Show the form for creating a new jurnal mengajar
     */
    public function create(Request $request, $mapelId)
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Ambil mapel
        $mapel = Mapel::findOrFail($mapelId);
        
        // Jika bukan admin, pastikan mapel tersebut diampu oleh guru yang login
        if (!$isAdmin) {
            if (!$user->guru_id) {
                abort(403, 'Akun Anda belum terhubung dengan data guru. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data guru di menu Manajemen User.');
            }
            
            if ($mapel->guru_id != $user->guru_id) {
                abort(403, 'Anda tidak memiliki akses untuk mapel ini.');
            }
            
            $guru = $user->guru;
        } else {
            $guru = $mapel->guru;
        }

        return view('jurnal-mengajar.create', compact('mapel', 'guru', 'isAdmin', 'user'));
    }

    /**
     * Store a newly created jurnal mengajar
     */
    public function store(Request $request, $mapelId)
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Validasi mapel
        $mapel = Mapel::findOrFail($mapelId);
        
        // Jika bukan admin, pastikan mapel tersebut diampu oleh guru yang login
        if (!$isAdmin) {
            if (!$user->guru_id) {
                abort(403, 'Akun Anda belum terhubung dengan data guru. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data guru di menu Manajemen User.');
            }
            
            if ($mapel->guru_id != $user->guru_id) {
                abort(403, 'Anda tidak memiliki akses untuk mapel ini.');
            }
        }

        $request->validate([
            'tanggal' => 'required|date',
            'jam_ke' => 'required|integer|min:1',
            'uraian_materi' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        // Jika admin, gunakan guru dari mapel. Jika guru, gunakan dari user
        $guruId = $isAdmin ? $mapel->guru_id : $user->guru_id;

        JurnalMengajar::create([
            'guru_id' => $guruId,
            'mapel_id' => $mapelId,
            'tanggal' => $request->tanggal,
            'jam_ke' => $request->jam_ke,
            'uraian_materi' => $request->uraian_materi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurnal-mengajar.mapel', $mapelId)
            ->with('success', 'Jurnal mengajar berhasil ditambahkan.');
    }

    /**
     * Display jurnal mengajar untuk mapel tertentu
     */
    public function showMapel(Request $request, $mapelId)
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Ambil mapel
        $mapel = Mapel::findOrFail($mapelId);
        
        // Jika bukan admin, pastikan mapel tersebut diampu oleh guru yang login
        if (!$isAdmin) {
            if (!$user->guru_id) {
                abort(403, 'Akun Anda belum terhubung dengan data guru. Silakan hubungi administrator untuk menghubungkan akun Anda dengan data guru di menu Manajemen User.');
            }
            
            if ($mapel->guru_id != $user->guru_id) {
                abort(403, 'Anda tidak memiliki akses untuk mapel ini.');
            }
        }

        // Query jurnal mengajar
        $query = JurnalMengajar::where('mapel_id', $mapelId)
            ->with(['guru', 'mapel']);
        
        // Jika bukan admin, filter hanya jurnal milik guru
        if (!$isAdmin) {
            $query->where('guru_id', $user->guru_id);
        }
        
        // Filter berdasarkan guru (untuk admin)
        if ($isAdmin && $request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }
        
        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal', '<=', $request->tanggal_sampai);
        }

        $jurnals = $query->latest('tanggal')
            ->latest('jam_ke')
            ->get();

        $guru = $isAdmin ? null : $user->guru;
        $gurus = $isAdmin ? \App\Models\Guru::where('status', 'Aktif')->get() : collect();

        return view('jurnal-mengajar.mapel', compact('mapel', 'jurnals', 'guru', 'isAdmin', 'gurus'));
    }

    /**
     * Display the specified jurnal mengajar
     */
    public function show(JurnalMengajar $jurnalMengajar)
    {
        $user = Auth::user();
        
        // Pastikan user adalah guru dan jurnal miliknya
        if (!$user->isAdmin()) {
            if (!$user->guru_id || $jurnalMengajar->guru_id != $user->guru_id) {
                abort(403, 'Anda tidak memiliki akses untuk melihat jurnal ini.');
            }
        }

        $jurnalMengajar->load(['guru', 'mapel']);

        return view('jurnal-mengajar.show', compact('jurnalMengajar'));
    }

    /**
     * Show the form for editing the specified jurnal mengajar
     */
    public function edit(JurnalMengajar $jurnalMengajar)
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Jika bukan admin, pastikan jurnal miliknya
        if (!$isAdmin) {
            if (!$user->guru_id || $jurnalMengajar->guru_id != $user->guru_id) {
                abort(403, 'Anda tidak memiliki akses untuk mengedit jurnal ini.');
            }
        }

        $jurnalMengajar->load(['guru', 'mapel']);

        return view('jurnal-mengajar.edit', compact('jurnalMengajar', 'isAdmin'));
    }

    /**
     * Update the specified jurnal mengajar
     */
    public function update(Request $request, JurnalMengajar $jurnalMengajar)
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Jika bukan admin, pastikan jurnal miliknya
        if (!$isAdmin) {
            if (!$user->guru_id || $jurnalMengajar->guru_id != $user->guru_id) {
                abort(403, 'Anda tidak memiliki akses untuk mengupdate jurnal ini.');
            }
        }

        $request->validate([
            'tanggal' => 'required|date',
            'jam_ke' => 'required|integer|min:1',
            'uraian_materi' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $jurnalMengajar->update($request->all());

        return redirect()->route('jurnal-mengajar.mapel', $jurnalMengajar->mapel_id)
            ->with('success', 'Jurnal mengajar berhasil diupdate.');
    }

    /**
     * Remove the specified jurnal mengajar
     */
    public function destroy(JurnalMengajar $jurnalMengajar)
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        
        // Jika bukan admin, pastikan jurnal miliknya
        if (!$isAdmin) {
            if (!$user->guru_id || $jurnalMengajar->guru_id != $user->guru_id) {
                abort(403, 'Anda tidak memiliki akses untuk menghapus jurnal ini.');
            }
        }

        $mapelId = $jurnalMengajar->mapel_id;
        $jurnalMengajar->delete();

        return redirect()->route('jurnal-mengajar.mapel', $mapelId)
            ->with('success', 'Jurnal mengajar berhasil dihapus.');
    }
}
