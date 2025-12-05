<?php

namespace App\Http\Controllers;

use App\Models\Sarpras;
use Illuminate\Http\Request;

class SarprasController extends Controller
{
    public function index(Request $request)
    {
        $query = Sarpras::query();

        // Filter berdasarkan nama barang
        if ($request->filled('nama_barang')) {
            $query->where('nama_barang', 'like', '%' . $request->nama_barang . '%');
        }

        // Filter berdasarkan kode inventaris
        if ($request->filled('kode_inventaris')) {
            $query->where('kode_inventaris', 'like', '%' . $request->kode_inventaris . '%');
        }

        // Filter berdasarkan kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        // Filter berdasarkan lokasi
        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }

        $sarpras = $query->latest()->get();

        return view('sarpras.index', compact('sarpras'));
    }

    public function create()
    {
        $this->checkSarprasManage();
        
        return view('sarpras.create');
    }

    public function store(Request $request)
    {
        $this->checkSarprasManage();
        
        $request->validate([
            'kode_inventaris' => 'required|unique:sarpras',
            'nama_barang' => 'required',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi' => 'required',
            'keterangan' => 'nullable',
        ]);

        Sarpras::create($request->all());

        return redirect()->route('sarpras.index')
            ->with('success', 'Data sarana dan prasarana berhasil ditambahkan.');
    }

    public function show(Sarpras $sarpra)
    {
        return view('sarpras.show', compact('sarpra'));
    }

    public function edit(Sarpras $sarpra)
    {
        $this->checkSarprasManage();
        
        return view('sarpras.edit', compact('sarpra'));
    }

    public function update(Request $request, Sarpras $sarpra)
    {
        $this->checkSarprasManage();
        
        $request->validate([
            'kode_inventaris' => 'required|unique:sarpras,kode_inventaris,' . $sarpra->id,
            'nama_barang' => 'required',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi' => 'required',
            'keterangan' => 'nullable',
        ]);

        $sarpra->update($request->all());

        return redirect()->route('sarpras.index')
            ->with('success', 'Data sarana dan prasarana berhasil diupdate.');
    }

    public function destroy(Sarpras $sarpra)
    {
        $this->checkSarprasManage();
        
        $sarpra->delete();

        return redirect()->route('sarpras.index')
            ->with('success', 'Data sarana dan prasarana berhasil dihapus.');
    }
}
