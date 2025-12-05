<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;
use App\Exports\MapelExport;
use App\Imports\MapelImport;
use Maatwebsite\Excel\Facades\Excel;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $query = Mapel::with('guru');

        // Filter berdasarkan nama mapel
        if ($request->filled('nama_mapel')) {
            $query->where('nama_mapel', 'like', '%' . $request->nama_mapel . '%');
        }

        // Filter berdasarkan kode mapel
        if ($request->filled('kode_mapel')) {
            $query->where('kode_mapel', 'like', '%' . $request->kode_mapel . '%');
        }

        // Filter berdasarkan tingkat
        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        // Filter berdasarkan guru
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        $mapels = $query->latest()->get();
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('mapel.index', compact('mapels', 'gurus'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('mapel.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'kode_mapel' => 'required|unique:mapel',
            'nama_mapel' => 'required',
        ]);

        Mapel::create($request->all());

        return redirect()->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function show(Mapel $mapel)
    {
        $mapel->load('guru');
        return view('mapel.show', compact('mapel'));
    }

    public function edit(Mapel $mapel)
    {
        $this->checkCanEdit();
        
        $gurus = Guru::where('status', 'Aktif')->get();
        return view('mapel.edit', compact('mapel', 'gurus'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'kode_mapel' => 'required|unique:mapel,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required',
        ]);

        $mapel->update($request->all());

        return redirect()->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil diupdate.');
    }

    public function destroy(Mapel $mapel)
    {
        $this->checkCanEdit();
        
        $mapel->delete();

        return redirect()->route('mapel.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }

    public function export()
    {
        return Excel::download(new MapelExport, 'mapel_' . date('Y-m-d_His') . '.xlsx');
    }

    public function import(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new MapelImport, $request->file('file'));
            return redirect()->route('mapel.index')
                ->with('success', 'Data mata pelajaran berhasil diimport.');
        } catch (\Exception $e) {
            return redirect()->route('mapel.index')
                ->with('error', 'Error importing data: ' . $e->getMessage());
        }
    }
}
