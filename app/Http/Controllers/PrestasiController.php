<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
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
        $query = Prestasi::with('siswa.kelas');

        // Filter berdasarkan siswa
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        // Filter berdasarkan jenis prestasi
        if ($request->filled('jenis_prestasi')) {
            $query->where('jenis_prestasi', $request->jenis_prestasi);
        }

        // Filter berdasarkan tingkat
        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        // Filter berdasarkan tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $prestasis = $query->latest('tanggal')->get();
        $siswas = Siswa::all();

        return view('prestasi.index', compact('prestasis', 'siswas'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        return view('prestasi.create');
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_prestasi' => 'required|string|max:255',
            'nama_prestasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tingkat' => 'required|string|max:255',
            'juara' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'tahun' => 'required|integer|min:2000|max:2100',
            'penyelenggara' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        Prestasi::create($data);

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function show(Prestasi $prestasi)
    {
        $prestasi->load('siswa.kelas');
        return view('prestasi.show', compact('prestasi'));
    }

    public function edit(Prestasi $prestasi)
    {
        $this->checkCanEdit();
        
        return view('prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis_prestasi' => 'required|string|max:255',
            'nama_prestasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tingkat' => 'required|string|max:255',
            'juara' => 'nullable|string|max:255',
            'tanggal' => 'required|date',
            'tahun' => 'required|integer|min:2000|max:2100',
            'penyelenggara' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($prestasi->foto) {
                Storage::disk('public')->delete($prestasi->foto);
            }
            $data['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        $prestasi->update($data);

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil diupdate.');
    }

    public function destroy(Prestasi $prestasi)
    {
        $this->checkCanEdit();
        
        // Hapus foto jika ada
        if ($prestasi->foto) {
            Storage::disk('public')->delete($prestasi->foto);
        }

        $prestasi->delete();

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil dihapus.');
    }
}
