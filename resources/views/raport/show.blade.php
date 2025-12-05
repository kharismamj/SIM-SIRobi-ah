@extends('layouts.app')

@section('title', 'Detail Raport - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-file-earmark-text me-2"></i>Detail Raport
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('raport.cetak', $raport) }}" class="btn btn-success text-white" target="_blank">
            <i class="bi bi-printer me-2"></i>Cetak
        </a>
        <a href="{{ route('raport.edit', $raport) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('raport.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-lilac mb-4">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Siswa</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Nama:</strong><br>
                        {{ $raport->siswa->nama }}
                    </div>
                    <div class="col-md-3">
                        <strong>NISN:</strong><br>
                        {{ $raport->siswa->nisn }}
                    </div>
                    <div class="col-md-3">
                        <strong>Kelas:</strong><br>
                        {{ $raport->kelas->nama_kelas }}
                    </div>
                    <div class="col-md-3">
                        <strong>Semester:</strong><br>
                        <span class="badge bg-info">{{ $raport->semester }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Nilai Mata Pelajaran</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mata Pelajaran</th>
                                <th>Tugas</th>
                                <th>Ulangan</th>
                                <th>Praktik</th>
                                <th>UTS</th>
                                <th>UAS</th>
                                <th>Nilai Akhir</th>
                                <th>Predikat</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($raport->nilai as $nilai)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $nilai->mapel->nama_mapel }}</td>
                                    <td class="text-center">{{ $nilai->nilai_tugas ? number_format($nilai->nilai_tugas, 2) : '-' }}</td>
                                    <td class="text-center">{{ $nilai->nilai_ulangan ? number_format($nilai->nilai_ulangan, 2) : '-' }}</td>
                                    <td class="text-center">{{ $nilai->nilai_praktik ? number_format($nilai->nilai_praktik, 2) : '-' }}</td>
                                    <td class="text-center">{{ $nilai->nilai_uts ? number_format($nilai->nilai_uts, 2) : '-' }}</td>
                                    <td class="text-center">{{ $nilai->nilai_uas ? number_format($nilai->nilai_uas, 2) : '-' }}</td>
                                    <td class="text-center">
                                        <strong>{{ $nilai->nilai_akhir ? number_format($nilai->nilai_akhir, 2) : '-' }}</strong>
                                    </td>
                                    <td class="text-center">
                                        @if($nilai->predikat)
                                            <span class="badge bg-{{ $nilai->predikat == 'A' ? 'success' : ($nilai->predikat == 'B' ? 'info' : ($nilai->predikat == 'C' ? 'warning' : 'danger')) }}">
                                                {{ $nilai->predikat }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $nilai->deskripsi_nilai ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">Tidak ada data nilai</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($raport->catatan_wali_kelas || $raport->saran)
        <div class="card card-lilac mt-4">
            <div class="card-lilac-header">
                <h5 class="mb-0">Catatan & Saran</h5>
            </div>
            <div class="card-body">
                @if($raport->catatan_wali_kelas)
                <div class="mb-3">
                    <strong>Catatan Wali Kelas:</strong>
                    <p>{{ $raport->catatan_wali_kelas }}</p>
                </div>
                @endif
                @if($raport->saran)
                <div>
                    <strong>Saran:</strong>
                    <p>{{ $raport->saran }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection




