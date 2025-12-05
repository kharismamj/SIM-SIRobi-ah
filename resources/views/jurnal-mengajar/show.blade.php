@extends('layouts.app')

@section('title', 'Detail Jurnal Mengajar - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-journal-text me-2"></i>Detail Jurnal Mengajar
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('jurnal-mengajar.edit', $jurnalMengajar) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('jurnal-mengajar.mapel', $jurnalMengajar->mapel_id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Jurnal Mengajar</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Guru</th>
                        <td>{{ $jurnalMengajar->guru->nama }}</td>
                    </tr>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <td>{{ $jurnalMengajar->mapel->nama_mapel }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ \Carbon\Carbon::parse($jurnalMengajar->tanggal)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Jam Pelajaran Ke</th>
                        <td>{{ $jurnalMengajar->jam_ke }}</td>
                    </tr>
                    <tr>
                        <th>Uraian Materi</th>
                        <td>{{ $jurnalMengajar->uraian_materi }}</td>
                    </tr>
                    @if($jurnalMengajar->keterangan)
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $jurnalMengajar->keterangan }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection











