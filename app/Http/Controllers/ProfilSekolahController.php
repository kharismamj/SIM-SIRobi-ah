<?php

namespace App\Http\Controllers;

use App\Models\ProfilSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProfilSekolahController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->isAdmin()) {
                abort(403, 'Akses ditolak. Hanya Administrator yang dapat mengakses halaman ini.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $profil = ProfilSekolah::first();
        return view('profil-sekolah.index', compact('profil'));
    }

    public function edit()
    {
        $profil = ProfilSekolah::first();
        if (!$profil) {
            $defaultSejarah = "Pondok Pesantren Al-Qur'an Robi'ah adalah sebuah lembaga pendidikan yang berada di bawah naungan Yayasan Robi'ah. Sebagai pondok pesantren yang relatif muda, Ponpes Al-Qur'an Robi'ah didirikan atas kerjasama antara seorang Wakif dengan praktisi pendidikan, tokoh masyarakat, ulama, umaro, serta melibatkan partisipasi masyarakat sekitar dengan beragam keahlian. Inspirasi didirikannya pondok pesantren ini berasal dari seorang Wakif yang sangat mencintai generasi muda Qur'ani. Cita-cita mereka adalah untuk menciptakan generasi Islam yang hafal Al-Qur'an, memahami maknanya, dan mengamalkan nilai-nilainya dalam kehidupan sehari-hari.\n\nPondok Pesantren Al-Qur'an Robi'ah diberi nama \"Robi'ah\" sebagai penghormatan kepada almarhum Hj. Robi'ah, Ibunda dari Drs H. Bahroji MM, yang telah mengabdikan dirinya dalam mendidik anak-anaknya menjadi manusia yang mencintai agama Islam. Pondok pesantren ini terletak di Jalan Blanak No. 16 Tegalsari, Kecamatan Tegal Barat, Kota Tegal. Lokasinya sangat strategis di tengah kota, sehingga mudah dijangkau dari berbagai arah.\n\nDengan luas lahan sekitar 2 hektar, Pondok Pesantren Al-Qur'an Robi'ah memiliki potensi yang besar untuk menjadi salah satu pesantren unggulan di wilayah Jawa Tengah bagian barat. Mereka bertekad terus mengembangkan inovasi, meningkatkan tampilan, dan mengoptimalkan input dan output dalam rangka mencetak generasi Qur'ani yang berkualitas. Selain menjawab kebutuhan masyarakat akan pendidikan Al-Qur'an, pondok pesantren ini juga berkomitmen meningkatkan mutu dan kualitas lulusannya. Untuk mewujudkan cita-cita luhur ini, pondok pesantren terus melakukan penataan internal organisasi guna mencapai status sebagai Pesantren Tahfidhul Qur'an, menjadi harapan bersama.\n\nPondok Pesantren Robi'ah memiliki misi besar untuk mencetak santri handal yang berdaya saing, sekaligus tetap menghargai kearifan budaya lokal dan mampu bersaing dalam skala global. Dalam usahanya untuk terus berkembang, Pondok Pesantren Robi'ah selalu berbenah dan berupaya memberikan yang terbaik bagi pendidikannya.";
            
            $defaultVisi = "Terwujudnya Peserta Didik Yang Berakhlaq Qur'ani, Amali dan Tinggi Prestasi";
            
            $defaultMisi = "Menanamkan nilai-nilai Islam melalui Tahsin (bacaan yang baik dan benar), Tafhim (Pemahaman), Tahfidz (Menghapal) dan Tathbik (Penerapan) Al-Quran dan as-Sunnah dalam semua aspek kehidupan.\nMenanamkan jiwa Patriot, leadership, teamwork, kemandirian, peka, visioner dan berwawasan luas.\nMenanamkan penguasaan Ilmu bahasa asing (Arab dan Inggris), Pengetahuan umum dan Teknologi serta mampu mengembangkan diri.";
            
            $profil = ProfilSekolah::create([
                'sejarah' => $defaultSejarah,
                'visi' => $defaultVisi,
                'misi' => $defaultMisi,
                'struktur_organisasi' => null,
            ]);
        }
        return view('profil-sekolah.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $profil = ProfilSekolah::first();
        
        if (!$profil) {
            $profil = ProfilSekolah::create();
        }

        $request->validate([
            'sejarah' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'struktur_organisasi' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'gambar_biaya' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'gambar_biaya_daftar_ulang' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = [
            'sejarah' => $request->sejarah,
            'visi' => $request->visi,
            'misi' => $request->misi,
        ];

        // Handle struktur organisasi upload
        if ($request->hasFile('struktur_organisasi')) {
            // Delete old image if exists
            if ($profil->struktur_organisasi) {
                Storage::disk('public')->delete($profil->struktur_organisasi);
            }
            $data['struktur_organisasi'] = $request->file('struktur_organisasi')->store('profil-sekolah', 'public');
        }

        // Handle gambar biaya upload
        if ($request->hasFile('gambar_biaya')) {
            // Delete old image if exists
            if ($profil->gambar_biaya) {
                Storage::disk('public')->delete($profil->gambar_biaya);
            }
            $data['gambar_biaya'] = $request->file('gambar_biaya')->store('profil-sekolah/biaya', 'public');
        }

        // Handle gambar biaya daftar ulang upload
        if ($request->hasFile('gambar_biaya_daftar_ulang')) {
            // Delete old image if exists
            if ($profil->gambar_biaya_daftar_ulang) {
                Storage::disk('public')->delete($profil->gambar_biaya_daftar_ulang);
            }
            $data['gambar_biaya_daftar_ulang'] = $request->file('gambar_biaya_daftar_ulang')->store('profil-sekolah/biaya', 'public');
        }

        $profil->update($data);

        return redirect()->route('profil-sekolah.index')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
