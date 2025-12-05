<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Mail\PendaftaranNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class PendaftaranController extends Controller
{
    public function __construct()
    {
        // Middleware hanya untuk route admin (index, show, edit, update, destroy)
        // Route create dan store adalah public, tidak perlu middleware admin
        $this->middleware(function ($request, $next) {
            // Skip middleware untuk route public
            $routeName = $request->route()->getName();
            if (in_array($routeName, ['pendaftaran.create', 'pendaftaran.store'])) {
                return $next($request);
            }
            
            // Untuk route admin, cek apakah user adalah admin
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        })->only(['index', 'show', 'edit', 'update', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pendaftaran = Pendaftaran::latest()->get();
        return view('pendaftaran.index', compact('pendaftaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $profilSekolah = \App\Models\ProfilSekolah::first();
        return view('pendaftaran.create', compact('profilSekolah'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|max:20',
            'nik' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'alergi' => 'nullable|string',
            'penyakit_bawaan' => 'nullable|string',
            'tau_dari_mana' => 'nullable|string|max:255',
            'ukuran_seragam' => 'nullable|string|max:50',
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'no_hp_ayah' => 'nullable|string|max:20',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'no_hp_ibu' => 'nullable|string|max:20',
            'asal_sekolah' => 'nullable|string|max:255',
            'kelas_daftar' => 'required_if:jenis_pendaftaran,MTS|in:7,8,9',
            'jenis_pendaftaran' => 'required|in:MTS,Takhasus',
            'bukti_transfer_pendaftaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Jika Takhasus, set kelas_daftar menjadi null
        if ($request->jenis_pendaftaran === 'Takhasus') {
            $data['kelas_daftar'] = null;
        }

        // Handle bukti transfer upload
        if ($request->hasFile('bukti_transfer_pendaftaran')) {
            $data['bukti_transfer_pendaftaran'] = $request->file('bukti_transfer_pendaftaran')->store('pendaftaran/bukti-transfer', 'public');
        }

        $pendaftaran = Pendaftaran::create($data);

        // Kirim notifikasi email
        $this->sendEmailNotification($pendaftaran);

        return redirect()->route('pendaftaran.create')
            ->with('success', 'Pendaftaran berhasil dikirim. Terima kasih!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pendaftaran $pendaftaran)
    {
        return view('pendaftaran.show', compact('pendaftaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pendaftaran $pendaftaran)
    {
        return view('pendaftaran.edit', compact('pendaftaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|max:20',
            'nik' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:Perempuan,Laki-laki',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'alergi' => 'nullable|string',
            'penyakit_bawaan' => 'nullable|string',
            'tau_dari_mana' => 'nullable|string|max:255',
            'ukuran_seragam' => 'nullable|string|max:50',
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'no_hp_ayah' => 'nullable|string|max:20',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'no_hp_ibu' => 'nullable|string|max:20',
            'asal_sekolah' => 'nullable|string|max:255',
            'kelas_daftar' => 'required_if:jenis_pendaftaran,MTS|in:7,8,9',
            'jenis_pendaftaran' => 'required|in:MTS,Takhasus',
            'bukti_transfer_pendaftaran' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:Baru,Diverifikasi,Diterima,Ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Jika Takhasus, set kelas_daftar menjadi null
        if ($request->jenis_pendaftaran === 'Takhasus') {
            $data['kelas_daftar'] = null;
        }

        // Handle bukti transfer upload
        if ($request->hasFile('bukti_transfer_pendaftaran')) {
            if ($pendaftaran->bukti_transfer_pendaftaran) {
                Storage::disk('public')->delete($pendaftaran->bukti_transfer_pendaftaran);
            }
            $data['bukti_transfer_pendaftaran'] = $request->file('bukti_transfer_pendaftaran')->store('pendaftaran/bukti-transfer', 'public');
        }

        $pendaftaran->update($data);

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pendaftaran $pendaftaran)
    {
        // Hapus bukti transfer jika ada
        if ($pendaftaran->bukti_transfer_pendaftaran) {
            Storage::disk('public')->delete($pendaftaran->bukti_transfer_pendaftaran);
        }

        $pendaftaran->delete();

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    /**
     * Send email notification when new registration is created
     */
    private function sendEmailNotification(Pendaftaran $pendaftaran)
    {
        try {
            // Email admin yang akan menerima notifikasi
            $adminEmail = env('ADMIN_EMAIL', 'mtsrobiah@gmail.com');
            
            // Kirim email notifikasi
            Mail::to($adminEmail)->send(new PendaftaranNotification($pendaftaran));
            
            \Log::info('Email notification sent successfully', [
                'email' => $adminEmail,
                'pendaftaran_id' => $pendaftaran->id
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to send email notification: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'pendaftaran_id' => $pendaftaran->id
            ]);
        }
    }
}
