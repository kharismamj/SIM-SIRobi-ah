<?php

namespace App\Http\Controllers;

use App\Models\Saran;
use Illuminate\Http\Request;

class SaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Saran::with('user');

        // Jika bukan administrator, hanya tampilkan saran milik user yang login
        if (!auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan nama (hanya untuk admin)
        if (auth()->user()->isAdmin() && $request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        // Filter berdasarkan judul
        if ($request->filled('judul')) {
            $query->where('judul', 'like', '%' . $request->judul . '%');
        }

        $sarans = $query->latest()->get();
        return view('saran.index', compact('sarans'));
    }

    public function create()
    {
        return view('saran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
        ]);

        Saran::create([
            'user_id' => auth()->id(),
            'nama' => auth()->user()->name ?? $request->nama,
            'email' => auth()->user()->email ?? $request->email,
            'judul' => $request->judul,
            'isi' => $request->isi,
        ]);

        return redirect()->route('saran.index')
            ->with('success', 'Saran Anda berhasil dikirim. Terima kasih atas saran yang telah Anda berikan!');
    }

    public function show(Saran $saran)
    {
        // Jika bukan administrator, pastikan hanya bisa melihat saran miliknya sendiri
        if (!auth()->user()->isAdmin() && $saran->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat saran ini.');
        }
        
        $saran->load('user');
        return view('saran.show', compact('saran'));
    }

    public function update(Request $request, Saran $saran)
    {
        // Hanya administrator yang bisa update saran
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk mengupdate saran.');
        }
        
        $request->validate([
            'status' => 'required|in:Baru,Dibaca,Dijawab',
            'balasan' => 'required_if:status,Dijawab',
        ]);

        $saran->update($request->only(['status', 'balasan']));

        return redirect()->route('saran.index')
            ->with('success', 'Saran berhasil diupdate.');
    }

    public function destroy(Saran $saran)
    {
        // Hanya administrator yang bisa menghapus saran
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus saran.');
        }
        
        $saran->delete();

        return redirect()->route('saran.index')
            ->with('success', 'Saran berhasil dihapus.');
    }
}
