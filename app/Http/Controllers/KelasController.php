<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::with('waliKelas');

        // Filter berdasarkan nama kelas
        if ($request->filled('nama_kelas')) {
            $query->where('nama_kelas', 'like', '%' . $request->nama_kelas . '%');
        }

        // Filter berdasarkan tingkat
        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        // Filter berdasarkan wali kelas
        if ($request->filled('wali_kelas_id')) {
            $query->where('wali_kelas_id', $request->wali_kelas_id);
        }

        $kelas = $query->latest()->get();
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('kelas.index', compact('kelas', 'gurus'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('kelas.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'nama_kelas' => 'required|unique:kelas',
            'tingkat' => 'required|in:7,8,9',
        ]);

        Kelas::create($request->all());

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kelas = Kelas::with(['waliKelas', 'siswa'])->findOrFail($id);
        return view('kelas.show', compact('kelas'));
    }

    public function edit($id)
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::findOrFail($id);
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('kelas.edit', compact('kelas', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::findOrFail($id);
        
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas,' . $kelas->id,
            'tingkat' => 'required|in:7,8,9',
        ]);

        $kelas->update($request->all());

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diupdate.');
    }

    public function destroy($id)
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::withCount('siswa')->findOrFail($id);
        
        // Cek apakah kelas memiliki siswa
        if ($kelas->siswa_count > 0) {
            return redirect()->route('kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki ' . $kelas->siswa_count . ' siswa. Silakan pindahkan atau hapus siswa terlebih dahulu.');
        }
        
        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
