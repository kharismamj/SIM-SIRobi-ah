@extends('layouts.app')

@section('title', 'Bantuan - SIRobi\'ah')

@section('content')
<div class="mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-question-circle me-2"></i>Panduan Penggunaan Website
    </h2>
    <p class="text-muted">Berikut adalah panduan lengkap untuk menggunakan Sistem Informasi SIRobi'ah</p>
</div>

<div class="row g-4">
    <!-- Dashboard -->
    <div class="col-md-12">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </h5>
            </div>
            <div class="card-body">
                <p>Dashboard menampilkan ringkasan data utama sistem:</p>
                <ul>
                    <li>Total Siswa, Guru, Kelas, dan Jadwal Hari Ini</li>
                    <li>Quick Actions untuk akses cepat ke fitur penting</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Manajemen Data -->
    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-people me-2"></i>Manajemen Siswa
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Menambah Siswa:</strong></p>
                <ol>
                    <li>Klik menu "Siswa" di sidebar</li>
                    <li>Klik tombol "Tambah Siswa"</li>
                    <li>Isi form data siswa (NISN, NISM, Nama, dll)</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong> Tambah, Edit, Hapus, dan Lihat Detail Siswa</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-badge me-2"></i>Manajemen Guru
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Menambah Guru:</strong></p>
                <ol>
                    <li>Klik menu "Guru" di sidebar</li>
                    <li>Klik tombol "Tambah Guru"</li>
                    <li>Isi form data guru</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong> Tambah, Edit, Hapus, dan Lihat Detail Guru</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-building me-2"></i>Manajemen Kelas
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Menambah Kelas:</strong></p>
                <ol>
                    <li>Klik menu "Kelas" di sidebar</li>
                    <li>Klik tombol "Tambah Kelas"</li>
                    <li>Isi nama kelas dan pilih wali kelas</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong> Tambah, Edit, Hapus, dan Lihat Detail Kelas</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-book me-2"></i>Mata Pelajaran
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Menambah Mata Pelajaran:</strong></p>
                <ol>
                    <li>Klik menu "Mata Pelajaran" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Isi nama dan kode mata pelajaran</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong> Tambah, Edit, Hapus, dan Lihat Detail Mata Pelajaran</p>
            </div>
        </div>
    </div>

    <!-- Tugas & Nilai -->
    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-journal-text me-2"></i>Tugas
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Membuat Tugas:</strong></p>
                <ol>
                    <li>Klik menu "Tugas" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Pilih Guru, Mata Pelajaran, Kelas</li>
                    <li>Isi judul, jenis (tugas/ulangan/praktik), dan tanggal</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong> Tambah, Edit, Hapus Tugas</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-star me-2"></i>Nilai
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Input Nilai:</strong></p>
                <ol>
                    <li>Klik menu "Nilai" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Pilih Tugas dan Siswa</li>
                    <li>Input nilai (0-100)</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong> Input, Edit, Hapus Nilai per Tugas</p>
            </div>
        </div>
    </div>

    <!-- Keuangan -->
    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-cash-coin me-2"></i>Keuangan
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Input Pemasukan/Pengeluaran:</strong></p>
                <ol>
                    <li>Klik menu "Keuangan" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Pilih Tipe (Pemasukan/Pengeluaran)</li>
                    <li>Isi kategori, jumlah, tanggal</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong></p>
                <ul>
                    <li>Input Pemasukan dan Pengeluaran</li>
                    <li>Filter berdasarkan tipe dan tanggal</li>
                    <li>Ringkasan Total Pemasukan, Pengeluaran, dan Saldo</li>
                    <li>Cetak Laporan PDF</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Raport -->
    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>Raport
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Membuat Raport:</strong></p>
                <ol>
                    <li>Klik menu "Raport" di sidebar</li>
                    <li>Klik "Konfigurasi" untuk mengatur bobot nilai dan deskripsi</li>
                    <li>Klik "Tambah" untuk membuat raport baru</li>
                    <li>Pilih Siswa, Kelas, Semester, Tahun Ajaran</li>
                    <li>Nilai akan dihitung otomatis dari data tugas dan nilai</li>
                    <li>Klik "Cetak" untuk download PDF raport</li>
                </ol>
                <p><strong>Fitur:</strong></p>
                <ul>
                    <li>Konfigurasi bobot nilai (Tugas, Ulangan, Praktik, UTS, UAS)</li>
                    <li>Deskripsi nilai otomatis</li>
                    <li>Generate nilai otomatis dari tugas dan nilai</li>
                    <li>Cetak raport PDF</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Fitur Lainnya -->
    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-calendar3 me-2"></i>Jadwal
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Membuat Jadwal:</strong></p>
                <ol>
                    <li>Klik menu "Jadwal" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Pilih Guru, Mata Pelajaran, Kelas, Hari, dan Jam</li>
                    <li>Klik "Simpan"</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-clipboard-check me-2"></i>Absensi
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Input Absensi:</strong></p>
                <ol>
                    <li>Klik menu "Absensi" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Pilih Siswa, Tanggal, dan Status (Hadir/Izin/Sakit/Alpa)</li>
                    <li>Klik "Simpan"</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-journal-bookmark me-2"></i>Jurnal Guru
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Input Jurnal Guru:</strong></p>
                <ol>
                    <li>Klik menu "Jurnal Guru" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Pilih Guru, Mata Pelajaran, Kelas</li>
                    <li>Isi tanggal, jam ke, kegiatan, dan jenis</li>
                    <li>Klik "Simpan"</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-folder2-open me-2"></i>Kurikulum
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Upload Berkas Kurikulum:</strong></p>
                <ol>
                    <li>Klik menu "Kurikulum" di sidebar</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Pilih jenis (Jadwal, Kaldik, KOM, Supervisi, Informasi Kegiatan)</li>
                    <li>Upload file (PDF, DOC, DOCX)</li>
                    <li>Klik "Simpan"</li>
                </ol>
                <p><strong>Fitur:</strong> Upload, Download, Edit, Hapus Berkas</p>
            </div>
        </div>
    </div>

    <!-- Saran & Bantuan -->
    <div class="col-md-12">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-chat-left-text me-2"></i>Saran
                </h5>
            </div>
            <div class="card-body">
                <p><strong>Cara Mengirim Saran:</strong></p>
                <ol>
                    <li>Klik menu "Saran" di navbar (bagian atas)</li>
                    <li>Klik tombol "Tambah"</li>
                    <li>Isi judul dan isi saran</li>
                    <li>Klik "Kirim"</li>
                </ol>
                <p><strong>Fitur:</strong> Kirim saran, Lihat status saran (Baru/Dibaca/Dijawab), Update status dan balasan</p>
            </div>
        </div>
    </div>

    <!-- Tips & Trik -->
    <div class="col-md-12">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightbulb me-2"></i>Tips & Trik
                </h5>
            </div>
            <div class="card-body">
                <ul>
                    <li><strong>Filter Data:</strong> Gunakan filter di halaman index untuk mencari data spesifik</li>
                    <li><strong>Pagination:</strong> Gunakan tombol pagination di bawah tabel untuk navigasi halaman</li>
                    <li><strong>Export PDF:</strong> Fitur keuangan dan raport memiliki tombol cetak untuk download PDF</li>
                    <li><strong>Validasi:</strong> Pastikan semua field yang wajib diisi sudah terisi sebelum menyimpan</li>
                    <li><strong>Konfigurasi Raport:</strong> Atur bobot nilai sebelum membuat raport agar perhitungan akurat</li>
                    <li><strong>Data Terintegrasi:</strong> Pastikan data tugas dan nilai sudah lengkap sebelum membuat raport</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Pertanyaan lebih lanjut?</strong> Silakan hubungi administrator sistem atau kirim saran melalui menu "Saran" di navbar.
    </div>
</div>
@endsection




