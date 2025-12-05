<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Tugas::with(['guru', 'mapel', 'kelas']);

        // Filter berdasarkan guru
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        // Filter berdasarkan mapel
        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }

        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter berdasarkan jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan judul
        if ($request->filled('judul')) {
            $query->where('judul', 'like', '%' . $request->judul . '%');
        }

        $tugas = $query->latest()->get();
        $gurus = Guru::where('status', 'Aktif')->get();
        $mapels = Mapel::all();
        $kelas = Kelas::all();
        return view('tugas.index', compact('tugas', 'gurus', 'mapels', 'kelas'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $gurus = Guru::where('status', 'Aktif')->get();
        $mapels = Mapel::all();
        $kelas = Kelas::all();
        return view('tugas.create', compact('gurus', 'mapels', 'kelas'));
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'judul' => 'required',
            'jenis' => 'required|in:tugas,ulangan,praktik,uts,uas',
            'tanggal_diberikan' => 'required|date',
            'tenggat' => 'required|date|after:tanggal_diberikan',
        ]);

        Tugas::create($request->all());

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show($id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->load(['guru', 'mapel', 'kelas']);
        return view('tugas.show', compact('tugas'));
    }

    public function edit($id)
    {
        $this->checkCanEdit();
        
        $tugas = Tugas::findOrFail($id);
        $gurus = Guru::where('status', 'Aktif')->get();
        $mapels = Mapel::all();
        $kelas = Kelas::all();
        return view('tugas.edit', compact('tugas', 'gurus', 'mapels', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $this->checkCanEdit();
        
        $tugas = Tugas::findOrFail($id);
        
        $request->validate([
            'guru_id' => 'required|exists:guru,id',
            'judul' => 'required',
            'jenis' => 'required|in:tugas,ulangan,praktik,uts,uas',
            'tanggal_diberikan' => 'required|date',
            'tenggat' => 'required|date|after:tanggal_diberikan',
        ]);

        $tugas->update($request->all());

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil diupdate.');
    }

    public function destroy($id)
    {
        $this->checkCanEdit();
        
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
