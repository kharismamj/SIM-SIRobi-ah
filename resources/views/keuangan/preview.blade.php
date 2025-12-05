@extends('layouts.app')

@section('title', 'Preview Laporan Keuangan - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-eye me-2"></i>Preview Laporan Keuangan
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
        <a href="{{ route('keuangan.laporan', request()->query()) }}" class="btn btn-success" target="_blank">
            <i class="bi bi-printer me-2"></i>Cetak PDF
        </a>
    </div>
</div>

<!-- Filter Form -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">Pilih Periode Laporan</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('keuangan.preview') }}" class="row g-3">
            <div class="col-md-3">
                <label for="tipe" class="form-label">Tipe</label>
                <select class="form-select" id="tipe" name="tipe">
                    <option value="">Semua</option>
                    <option value="Pemasukan" {{ request('tipe') == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="Pengeluaran" {{ request('tipe') == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="tanggal_awal" class="form-label">Tanggal Awal <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" 
                       value="{{ request('tanggal_awal', $tanggalAwal) }}" required>
            </div>
            <div class="col-md-3">
                <label for="tanggal_akhir" class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" 
                       value="{{ request('tanggal_akhir', $tanggalAkhir) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-lilac w-100">
                        <i class="bi bi-search me-2"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Preview Content -->
<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Laporan Keuangan</h5>
        <p class="mb-0 text-muted">
            Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d F Y') }} - {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d F Y') }}
        </p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Siswa</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($keuangans as $keuangan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $keuangan->tanggal ? \Carbon\Carbon::parse($keuangan->tanggal)->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($keuangan->tipe == 'Pemasukan')
                                    <span class="badge bg-success">{{ $keuangan->tipe }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $keuangan->tipe }}</span>
                                @endif
                            </td>
                            <td>{{ $keuangan->kategori ?? '-' }}</td>
                            <td>{{ $keuangan->jenis ?? '-' }}</td>
                            <td>{{ $keuangan->siswa->nama ?? '-' }}</td>
                            <td>
                                <strong class="{{ $keuangan->tipe == 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                                    {{ $keuangan->tipe == 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($keuangan->jumlah, 0, ',', '.') }}
                                </strong>
                            </td>
                            <td>
                                @if($keuangan->status == 'Lunas')
                                    <span class="badge bg-success">{{ $keuangan->status }}</span>
                                @elseif($keuangan->status == 'Belum Lunas')
                                    <span class="badge bg-danger">{{ $keuangan->status }}</span>
                                @elseif($keuangan->status == 'Cicilan')
                                    <span class="badge bg-warning">{{ $keuangan->status }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($keuangan->keterangan ?? '-', 30) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data untuk periode ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 p-3" style="background-color: #f8f9fa; border-radius: 8px;">
            <div class="row">
                <div class="col-md-4">
                    <strong>Total Pemasukan:</strong>
                    <h4 class="text-success">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
                </div>
                <div class="col-md-4">
                    <strong>Total Pengeluaran:</strong>
                    <h4 class="text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
                </div>
                <div class="col-md-4">
                    <strong>Saldo:</strong>
                    <h4 style="color: {{ $saldo >= 0 ? '#198754' : '#dc3545' }};">
                        Rp {{ number_format($saldo, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

