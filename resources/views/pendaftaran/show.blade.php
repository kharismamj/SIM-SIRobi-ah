@extends('layouts.app')

@section('title', 'Detail Pendaftaran - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-clipboard-check me-2"></i>Detail Pendaftaran
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('pendaftaran.edit', $pendaftaran->id) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Data Calon Siswa -->
        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0">Data Calon Siswa</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama</th>
                        <td>{{ $pendaftaran->nama }}</td>
                    </tr>
                    <tr>
                        <th>NISN</th>
                        <td>{{ $pendaftaran->nisn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>NIK</th>
                        <td>{{ $pendaftaran->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $pendaftaran->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>{{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pendaftaran->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Alergi</th>
                        <td>{{ $pendaftaran->alergi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Penyakit Bawaan</th>
                        <td>{{ $pendaftaran->penyakit_bawaan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tau MTs/Ponpes Robi'ah dari mana</th>
                        <td>{{ $pendaftaran->tau_dari_mana ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Ukuran Seragam</th>
                        <td>{{ $pendaftaran->ukuran_seragam ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0">Data Orang Tua</h5>
            </div>
            <div class="card-body">
                <h6 class="text-muted mb-3">Ayah</h6>
                <table class="table table-borderless mb-4">
                    <tr>
                        <th width="200">Nama</th>
                        <td>{{ $pendaftaran->nama_ayah }}</td>
                    </tr>
                    <tr>
                        <th>Pekerjaan</th>
                        <td>{{ $pendaftaran->pekerjaan_ayah ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>{{ $pendaftaran->no_hp_ayah ?? '-' }}</td>
                    </tr>
                </table>

                <h6 class="text-muted mb-3">Ibu</h6>
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Nama</th>
                        <td>{{ $pendaftaran->nama_ibu }}</td>
                    </tr>
                    <tr>
                        <th>Pekerjaan</th>
                        <td>{{ $pendaftaran->pekerjaan_ibu ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>{{ $pendaftaran->no_hp_ibu ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Data Pendaftaran -->
        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0">Data Pendaftaran</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Asal Sekolah</th>
                        <td>{{ $pendaftaran->asal_sekolah ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Pendaftaran</th>
                        <td>{{ $pendaftaran->jenis_pendaftaran }}</td>
                    </tr>
                    <tr>
                        <th>Kelas Daftar</th>
                        <td>{{ $pendaftaran->kelas_daftar ? 'Kelas ' . $pendaftaran->kelas_daftar : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($pendaftaran->status == 'Baru')
                                <span class="badge bg-primary">Baru</span>
                            @elseif($pendaftaran->status == 'Diverifikasi')
                                <span class="badge bg-info">Diverifikasi</span>
                            @elseif($pendaftaran->status == 'Diterima')
                                <span class="badge bg-success">Diterima</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @if($pendaftaran->catatan_admin)
                    <tr>
                        <th>Catatan Admin</th>
                        <td>{{ $pendaftaran->catatan_admin }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Tanggal Daftar</th>
                        <td>{{ $pendaftaran->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Dokumen -->
        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0">Dokumen</h5>
            </div>
            <div class="card-body">
                @if($pendaftaran->bukti_transfer_pendaftaran)
                    <div>
                        <label class="form-label">Bukti Transfer Pendaftaran</label>
                        <div>
                            <img src="{{ Storage::url($pendaftaran->bukti_transfer_pendaftaran) }}" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 300px;">
                        </div>
                    </div>
                @else
                    <p class="text-muted">Tidak ada dokumen yang diupload</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

