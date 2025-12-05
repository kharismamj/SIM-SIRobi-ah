@extends('layouts.app')

@section('title', 'Detail Tunggakan ' . $jenis . ' - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-exclamation-triangle me-2"></i>Detail Tunggakan {{ $jenis }}
    </h2>
    <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header bg-warning text-dark">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>Daftar Santri yang Menunggak {{ $jenis }}
        </h5>
    </div>
    <div class="card-body">
        @if(count($detailTunggakan) > 0)
            <div class="table-responsive">
                <table class="table table-hover table-lilac">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Santri</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            @if($jenis == 'Syahriyyah')
                                <th>Bulan yang Menunggak</th>
                            @else
                                <th>Detail Tunggakan</th>
                            @endif
                            <th>Total Tunggakan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detailTunggakan as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $detail['siswa']->nama }}</strong>
                                </td>
                                <td>{{ $detail['siswa']->nisn }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $detail['siswa']->kelas ? $detail['siswa']->kelas->nama_kelas : '-' }}
                                    </span>
                                </td>
                                <td>
                                    @if($jenis == 'Syahriyyah')
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($detail['tunggakan'] as $t)
                                                <span class="badge bg-warning text-dark" title="Nominal: Rp {{ number_format($t['nominal'], 0, ',', '.') }}, Dibayar: Rp {{ number_format($t['dibayar'], 0, ',', '.') }}, Sisa: Rp {{ number_format($t['sisa'], 0, ',', '.') }}">
                                                    {{ $t['nama_bulan'] }}
                                                    <br>
                                                    <small>Rp {{ number_format($t['sisa'], 0, ',', '.') }}</small>
                                                </span>
                                            @endforeach
                                        </div>
                                    @elseif($jenis == 'Daftar Ulang')
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($detail['tunggakan'] as $t)
                                                <span class="badge bg-warning text-dark" title="Nominal: Rp {{ number_format($t['nominal'], 0, ',', '.') }}, Dibayar: Rp {{ number_format($t['dibayar'], 0, ',', '.') }}, Sisa: Rp {{ number_format($t['sisa'], 0, ',', '.') }}">
                                                    Tahun {{ $t['tahun'] }}
                                                    <br>
                                                    <small>Rp {{ number_format($t['sisa'], 0, ',', '.') }}</small>
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <div>
                                            @foreach($detail['tunggakan'] as $t)
                                                <div class="mb-1">
                                                    <span class="badge bg-warning text-dark">
                                                        Nominal: Rp {{ number_format($t['nominal'], 0, ',', '.') }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">
                                                        Dibayar: Rp {{ number_format($t['dibayar'], 0, ',', '.') }} | 
                                                        Sisa: Rp {{ number_format($t['sisa'], 0, ',', '.') }}
                                                    </small>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong class="text-danger">
                                        Rp {{ number_format($detail['total'], 0, ',', '.') }}
                                    </strong>
                                </td>
                                <td>
                                    @if($jenis == 'Syahriyyah')
                                        <a href="{{ route('keuangan.pembayaran.syahriyyah') }}?siswa={{ $detail['siswa']->id }}" class="btn btn-sm btn-success">
                                            <i class="bi bi-cash-coin me-1"></i>Bayar
                                        </a>
                                    @elseif($jenis == 'Daftar Ulang')
                                        <a href="{{ route('keuangan.pembayaran.daftar-ulang') }}?siswa={{ $detail['siswa']->id }}" class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-cash-coin me-1"></i>Bayar
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 p-3 bg-light rounded">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Total Santri yang Menunggak:</strong>
                        <h4 class="text-warning">{{ count($detailTunggakan) }} Santri</h4>
                    </div>
                    <div class="col-md-6">
                        <strong>Total Nominal Tunggakan:</strong>
                        <h4 class="text-danger">
                            Rp {{ number_format(array_sum(array_column($detailTunggakan, 'total')), 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-check-circle-fill" style="font-size: 4rem; color: #28a745;"></i>
                <h4 class="mt-3 text-success">Tidak Ada Tunggakan</h4>
                <p class="text-muted">Semua santri sudah melunasi pembayaran {{ $jenis }}</p>
            </div>
        @endif
    </div>
</div>
@endsection

