<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProfilSekolah;

class ProfilSekolahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah sudah ada data
        if (ProfilSekolah::count() > 0) {
            return;
        }

        $sejarah = "Pondok Pesantren Al-Qur'an Robi'ah adalah sebuah lembaga pendidikan yang berada di bawah naungan Yayasan Robi'ah. Sebagai pondok pesantren yang relatif muda, Ponpes Al-Qur'an Robi'ah didirikan atas kerjasama antara seorang Wakif dengan praktisi pendidikan, tokoh masyarakat, ulama, umaro, serta melibatkan partisipasi masyarakat sekitar dengan beragam keahlian. Inspirasi didirikannya pondok pesantren ini berasal dari seorang Wakif yang sangat mencintai generasi muda Qur'ani. Cita-cita mereka adalah untuk menciptakan generasi Islam yang hafal Al-Qur'an, memahami maknanya, dan mengamalkan nilai-nilainya dalam kehidupan sehari-hari.\n\nPondok Pesantren Al-Qur'an Robi'ah diberi nama \"Robi'ah\" sebagai penghormatan kepada almarhum Hj. Robi'ah, Ibunda dari Drs H. Bahroji MM, yang telah mengabdikan dirinya dalam mendidik anak-anaknya menjadi manusia yang mencintai agama Islam. Pondok pesantren ini terletak di Jalan Blanak No. 16 Tegalsari, Kecamatan Tegal Barat, Kota Tegal. Lokasinya sangat strategis di tengah kota, sehingga mudah dijangkau dari berbagai arah.\n\nDengan luas lahan sekitar 2 hektar, Pondok Pesantren Al-Qur'an Robi'ah memiliki potensi yang besar untuk menjadi salah satu pesantren unggulan di wilayah Jawa Tengah bagian barat. Mereka bertekad terus mengembangkan inovasi, meningkatkan tampilan, dan mengoptimalkan input dan output dalam rangka mencetak generasi Qur'ani yang berkualitas. Selain menjawab kebutuhan masyarakat akan pendidikan Al-Qur'an, pondok pesantren ini juga berkomitmen meningkatkan mutu dan kualitas lulusannya. Untuk mewujudkan cita-cita luhur ini, pondok pesantren terus melakukan penataan internal organisasi guna mencapai status sebagai Pesantren Tahfidhul Qur'an, menjadi harapan bersama.\n\nPondok Pesantren Robi'ah memiliki misi besar untuk mencetak santri handal yang berdaya saing, sekaligus tetap menghargai kearifan budaya lokal dan mampu bersaing dalam skala global. Dalam usahanya untuk terus berkembang, Pondok Pesantren Robi'ah selalu berbenah dan berupaya memberikan yang terbaik bagi pendidikannya.";

        $visi = "Terwujudnya Peserta Didik Yang Berakhlaq Qur'ani, Amali dan Tinggi Prestasi";

        $misi = "Menanamkan nilai-nilai Islam melalui Tahsin (bacaan yang baik dan benar), Tafhim (Pemahaman), Tahfidz (Menghapal) dan Tathbik (Penerapan) Al-Quran dan as-Sunnah dalam semua aspek kehidupan.\nMenanamkan jiwa Patriot, leadership, teamwork, kemandirian, peka, visioner dan berwawasan luas.\nMenanamkan penguasaan Ilmu bahasa asing (Arab dan Inggris), Pengetahuan umum dan Teknologi serta mampu mengembangkan diri.";

        ProfilSekolah::create([
            'sejarah' => $sejarah,
            'visi' => $visi,
            'misi' => $misi,
            'struktur_organisasi' => null,
        ]);
    }
}
