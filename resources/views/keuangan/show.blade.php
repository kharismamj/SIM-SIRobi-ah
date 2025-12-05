@extends('layouts.app')

@section('title', 'Detail Keuangan - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-cash-coin me-2"></i>Detail Keuangan
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('keuangan.edit', $keuangan) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Keuangan</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Tipe</th>
                        <td>
                            @if($keuangan->tipe == 'Pemasukan')
                                <span class="badge bg-success">{{ $keuangan->tipe }}</span>
                            @else
                                <span class="badge bg-danger">{{ $keuangan->tipe }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $keuangan->kategori ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis</th>
                        <td>{{ $keuangan->jenis ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Siswa</th>
                        <td>{{ $keuangan->siswa->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td><strong>Rp {{ number_format($keuangan->jumlah, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $keuangan->tanggal ? \Carbon\Carbon::parse($keuangan->tanggal)->format('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($keuangan->status == 'Lunas')
                                <span class="badge bg-success">{{ $keuangan->status }}</span>
                            @elseif($keuangan->status == 'Belum Lunas')
                                <span class="badge bg-danger">{{ $keuangan->status }}</span>
                            @else
                                <span class="badge bg-warning">{{ $keuangan->status }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $keuangan->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $keuangan->created_at ? $keuangan->created_at->format('d F Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

