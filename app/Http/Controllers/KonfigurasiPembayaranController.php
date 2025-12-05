<?php

namespace App\Http\Controllers;

use App\Models\KonfigurasiPembayaran;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KonfigurasiPembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $konfigurasi = KonfigurasiPembayaran::with('kelas')->get()->groupBy('kelas_id');
        $kelas = Kelas::all();
        $jenisPembayaran = ['Syahriyyah', 'Daftar Ulang', 'Biaya Lain'];
        
        return view('konfigurasi-pembayaran.index', compact('konfigurasi', 'kelas', 'jenisPembayaran'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_pembayaran' => 'required|in:Syahriyyah,Daftar Ulang,Biaya Lain',
            'nominal' => 'required|numeric|min:0',
            'tahun' => 'nullable|integer|min:2020|max:2100',
            'keterangan' => 'nullable|string',
        ]);

        $data = [
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
        ];
        
        if ($request->jenis_pembayaran == 'Daftar Ulang' && $request->tahun) {
            $data['tahun'] = $request->tahun;
        }
        
        $where = [
            'kelas_id' => $request->kelas_id,
            'jenis_pembayaran' => $request->jenis_pembayaran,
        ];
        
        if ($request->jenis_pembayaran == 'Daftar Ulang') {
            $where['tahun'] = $request->tahun ?? null;
        } else {
            $where['tahun'] = null;
        }
        
        KonfigurasiPembayaran::updateOrCreate($where, $data);

        return redirect()->route('konfigurasi-pembayaran.index')
            ->with('success', 'Konfigurasi pembayaran berhasil disimpan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KonfigurasiPembayaran $konfigurasiPembayaran)
    {
        $request->validate([
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $konfigurasiPembayaran->update($request->only(['nominal', 'keterangan']));

        return redirect()->route('konfigurasi-pembayaran.index')
            ->with('success', 'Konfigurasi pembayaran berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KonfigurasiPembayaran $konfigurasiPembayaran)
    {
        $konfigurasiPembayaran->delete();

        return redirect()->route('konfigurasi-pembayaran.index')
            ->with('success', 'Konfigurasi pembayaran berhasil dihapus.');
    }
}
