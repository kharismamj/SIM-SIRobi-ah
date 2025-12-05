<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Exports\SiswaExport;
use App\Exports\SiswaTemplateExport;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelas')
            ->where('status', 'Aktif'); // Hanya tampilkan siswa aktif

        // Filter berdasarkan nama
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Filter berdasarkan jenis kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter berdasarkan NISN
        if ($request->filled('nisn')) {
            $query->where('nisn', 'like', '%' . $request->nisn . '%');
        }

        $siswas = $query->latest()->get();
        $kelas = Kelas::all();

        return view('siswa.index', compact('siswas', 'kelas'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'nisn' => 'required|unique:siswa',
            'nism' => 'required|unique:siswa',
            'nik' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'tanggal_diterima' => 'required|date',
            'nama_ayah' => 'required',
            'nama_ibu' => 'required',
            'alergi' => 'nullable',
            'penyakit_bawaan' => 'nullable',
        ]);

        // Auto-generate NISPP dari nomor terakhir
        $allNispp = Siswa::whereNotNull('nispp')
            ->where('nispp', '!=', '')
            ->pluck('nispp')
            ->toArray();

        $maxNumber = 0;
        foreach ($allNispp as $nispp) {
            // Extract nomor dari NISPP (asumsi format: angka saja)
            $number = (int) preg_replace('/[^0-9]/', '', $nispp);
            if ($number > $maxNumber) {
                $maxNumber = $number;
            }
        }

        $nextNumber = $maxNumber + 1;
        $nextNispp = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['nispp'] = $nextNispp;

        Siswa::create($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('kelas');
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $this->checkCanEdit();
        
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'nisn' => 'required|unique:siswa,nisn,' . $siswa->id,
            'nism' => 'required|unique:siswa,nism,' . $siswa->id,
            'nispp' => 'required',
            'nik' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'tanggal_diterima' => 'required|date',
            'nama_ayah' => 'required',
            'nama_ibu' => 'required',
            'alergi' => 'nullable',
            'penyakit_bawaan' => 'nullable',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diupdate.');
    }

    public function destroy(Siswa $siswa)
    {
        $this->checkCanEdit();
        
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $kelasId = $request->get('kelas_id');

        // Cek apakah ada data
        $query = Siswa::query();
        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }
        $count = $query->count();

        if ($count == 0) {
            return redirect()->route('siswa.index')
                ->with('error', 'Tidak ada data siswa untuk diexport. Data kosong.');
        }

        $filename = 'siswa_' . date('Y-m-d_His') . '.xlsx';

        if ($kelasId) {
            $kelas = Kelas::find($kelasId);
            $filename = 'siswa_' . ($kelas ? str_replace(' ', '_', $kelas->nama_kelas) : '') . '_' . date('Y-m-d_His') . '.xlsx';
        }

        return Excel::download(new SiswaExport($kelasId), $filename);
    }

    public function downloadTemplate()
    {
        try {
            $filename = 'template_siswa_' . date('Y-m-d_His') . '.xlsx';
            return Excel::download(new SiswaTemplateExport(), $filename);
        } catch (\Exception $e) {
            return redirect()->route('siswa.index')
                ->with('error', 'Error downloading template: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $this->checkCanEdit();
        
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            Excel::import(new SiswaImport, $request->file('file'));
            return redirect()->route('siswa.index')
                ->with('success', 'Data siswa berhasil diimport.');
        } catch (\Exception $e) {
            return redirect()->route('siswa.index')
                ->with('error', 'Error importing data: ' . $e->getMessage());
        }
    }
}
