<?php

namespace App\Http\Controllers;

use App\Models\Kurikulum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KurikulumController extends Controller
{
    public function index(Request $request)
    {
        $query = Kurikulum::query();

        // Filter berdasarkan jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan nama berkas
        if ($request->filled('nama_berkas')) {
            $query->where('nama_berkas', 'like', '%' . $request->nama_berkas . '%');
        }

        $kurikulums = $query->latest()->get();
        return view('kurikulum.index', compact('kurikulums'));
    }

    public function create()
    {
        $this->checkKurikulumManage();
        
        return view('kurikulum.create');
    }

    public function store(Request $request)
    {
        $this->checkKurikulumManage();
        
        $request->validate([
            'jenis' => 'required|in:Jadwal,Kaldik,KOM,Supervisi,Informasi Kegiatan',
            'nama_berkas' => 'required',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $file = $request->file('file')->store('kurikulum', 'public');

        Kurikulum::create([
            'jenis' => $request->jenis,
            'nama_berkas' => $request->nama_berkas,
            'file' => $file,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('kurikulum.index')
            ->with('success', 'Berkas kurikulum berhasil ditambahkan.');
    }

    public function show(Kurikulum $kurikulum)
    {
        return view('kurikulum.show', compact('kurikulum'));
    }

    public function edit(Kurikulum $kurikulum)
    {
        $this->checkKurikulumManage();
        
        return view('kurikulum.edit', compact('kurikulum'));
    }

    public function update(Request $request, Kurikulum $kurikulum)
    {
        $this->checkKurikulumManage();
        
        $request->validate([
            'jenis' => 'required|in:Jadwal,Kaldik,KOM,Supervisi,Informasi Kegiatan',
            'nama_berkas' => 'required',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $data = [
            'jenis' => $request->jenis,
            'nama_berkas' => $request->nama_berkas,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($kurikulum->file);
            $data['file'] = $request->file('file')->store('kurikulum', 'public');
        }

        $kurikulum->update($data);

        return redirect()->route('kurikulum.index')
            ->with('success', 'Berkas kurikulum berhasil diupdate.');
    }

    public function destroy(Kurikulum $kurikulum)
    {
        $this->checkKurikulumManage();
        
        Storage::disk('public')->delete($kurikulum->file);
        $kurikulum->delete();

        return redirect()->route('kurikulum.index')
            ->with('success', 'Berkas kurikulum berhasil dihapus.');
    }

    public function download($id)
    {
        $kurikulum = Kurikulum::findOrFail($id);
        
        if (!$kurikulum->file || !Storage::disk('public')->exists($kurikulum->file)) {
            abort(404, 'File tidak ditemukan.');
        }

        $filePath = Storage::disk('public')->path($kurikulum->file);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $fileName = $kurikulum->nama_berkas . '.' . $extension;

        return response()->download($filePath, $fileName);
    }
}
