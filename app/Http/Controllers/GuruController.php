<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use App\Exports\GuruExport;
use App\Exports\GuruTemplateExport;
use App\Imports\GuruImport;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::query();

        // Filter berdasarkan nama
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan NIPY
        if ($request->filled('nipy')) {
            $query->where('nipy', 'like', '%' . $request->nipy . '%');
        }

        if ($request->filled('nik')) {
            $query->where('nik', 'like', '%' . $request->nik . '%');
        }

        if ($request->filled('tempat_lahir')) {
            $query->where('tempat_lahir', 'like', '%' . $request->tempat_lahir . '%');
        }

        $gurus = $query->latest()->get();
        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        $this->checkCanEdit();
        
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $this->checkCanEdit();
        
        $data = $request->validate($this->rules());

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        Guru::create($data);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Guru $guru)
    {
        return view('guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        $this->checkCanEdit();
        
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $this->checkCanEdit();
        
        $data = $request->validate($this->rules($guru));

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old foto if exists
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $guru->update($data);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diupdate.');
    }

    public function destroy(Guru $guru)
    {
        $this->checkCanEdit();
        
        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    public function export()
    {
        // Cek apakah ada data
        $count = Guru::count();

        if ($count == 0) {
            return redirect()->route('guru.index')
                ->with('error', 'Tidak ada data guru untuk diexport. Data kosong.');
        }

        return Excel::download(new GuruExport, 'guru_' . date('Y-m-d_His') . '.xlsx');
    }

    public function downloadTemplate()
    {
        try {
            $filename = 'template_guru_' . date('Y-m-d_His') . '.xlsx';
            return Excel::download(new GuruTemplateExport(), $filename);
        } catch (\Exception $e) {
            return redirect()->route('guru.index')
                ->with('error', 'Error downloading template: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            $import = new GuruImport();
            Excel::import($import, $request->file('file'));
            
            return redirect()->route('guru.index')
                ->with('success', 'Data guru berhasil diimport.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            
            foreach ($failures as $failure) {
                $errorMessages[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
            }
            
            return redirect()->route('guru.index')
                ->with('error', 'Error importing data: ' . implode(' | ', $errorMessages));
        } catch (\Exception $e) {
            return redirect()->route('guru.index')
                ->with('error', 'Error importing data: ' . $e->getMessage());
        }
    }

    private function rules(?Guru $guru = null): array
    {
        $guruId = $guru?->id;

        return [
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'tmt' => 'required|date',
            'nik' => [
                'required',
                'string',
                'max:25',
                Rule::unique('guru', 'nik')->ignore($guruId),
            ],
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:25',
            'status' => 'required|in:Aktif,Tidak Aktif,Cuti,Mutasi',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
