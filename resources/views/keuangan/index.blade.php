@extends('layouts.app')

@section('title', 'Keuangan - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-cash-coin me-2"></i>Keuangan
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('keuangan.pembayaran.syahriyyah') }}" class="btn btn-success" title="Pembayaran Syahriyyah">
            <i class="bi bi-calendar-check me-2"></i>Bayar Syahriyyah
        </a>
        <a href="{{ route('keuangan.pembayaran.daftar-ulang') }}" class="btn btn-info text-white" title="Pembayaran Daftar Ulang">
            <i class="bi bi-file-earmark-text me-2"></i>Bayar Daftar Ulang
        </a>
        <a href="{{ route('keuangan.create') }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah
        </a>
        <a href="{{ route('keuangan.preview', request()->query()) }}" class="btn btn-secondary">
            <i class="bi bi-eye me-2"></i>Preview Laporan
        </a>
    </div>
</div>


<!-- Filter -->
<div class="card card-lilac mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('keuangan.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="tipe" class="form-label">Tipe</label>
                <select class="form-select" id="tipe" name="tipe">
                    <option value="">Semua</option>
                    <option value="Pemasukan" {{ request('tipe') == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="Pengeluaran" {{ request('tipe') == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
            </div>
            <div class="col-md-3">
                <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-lilac w-100">
                        <i class="bi bi-search me-2"></i>Filter
                    </button>
                    <a href="{{ route('keuangan.index') }}" class="btn btn-secondary w-100">
                        <i class="bi bi-x-circle me-2"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-lilac">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Pemasukan</h6>
                        <h3 class="mb-0 text-success">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                    </div>
                    <div style="width: 60px; height: 60px; background: #d1e7dd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-arrow-down-circle-fill" style="font-size: 2rem; color: #198754;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-lilac">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Pengeluaran</h6>
                        <h3 class="mb-0 text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                    </div>
                    <div style="width: 60px; height: 60px; background: #f8d7da; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-arrow-up-circle-fill" style="font-size: 2rem; color: #dc3545;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-lilac">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Saldo</h6>
                        <h3 class="mb-0" style="color: {{ $saldo >= 0 ? '#198754' : '#dc3545' }};">
                            Rp {{ number_format($saldo, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div style="width: 60px; height: 60px; background: var(--lilac-100); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-wallet2" style="font-size: 2rem; color: var(--lilac-400);"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-lilac">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Konfigurasi Pembayaran</h6>
                        <a href="{{ route('konfigurasi-pembayaran.index') }}" class="btn btn-sm btn-lilac mt-2">
                            <i class="bi bi-gear me-2"></i>Atur Pembayaran
                        </a>
                    </div>
                    <div style="width: 60px; height: 60px; background: var(--lilac-100); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-gear" style="font-size: 2rem; color: var(--lilac-400);"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tunggakan Pembayaran -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <a href="{{ route('keuangan.tunggakan.detail', 'Syahriyyah') }}" style="text-decoration: none; color: inherit;">
            <div class="card card-lilac border-warning" style="cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Tunggakan Syahriyyah</h6>
                            <h3 class="mb-0 text-warning">{{ $tunggakanSyahriyyah }} Santri</h3>
                            <small class="text-muted">Klik untuk detail</small>
                        </div>
                        <div style="width: 60px; height: 60px; background: #fff3cd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-exclamation-triangle-fill" style="font-size: 2rem; color: #ffc107;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('keuangan.tunggakan.detail', 'Daftar Ulang') }}" style="text-decoration: none; color: inherit;">
            <div class="card card-lilac border-warning" style="cursor: pointer; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Tunggakan Daftar Ulang</h6>
                            <h3 class="mb-0 text-warning">{{ $tunggakanDaftarUlang }} Santri</h3>
                            <small class="text-muted">Klik untuk detail</small>
                        </div>
                        <div style="width: 60px; height: 60px; background: #fff3cd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-exclamation-triangle-fill" style="font-size: 2rem; color: #ffc107;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <div class="card card-lilac border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Tunggakan Biaya Lain</h6>
                        <h3 class="mb-0 text-warning">{{ $tunggakanBiayaLain }} Santri</h3>
                    </div>
                    <div style="width: 60px; height: 60px; background: #fff3cd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 2rem; color: #ffc107;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Siswa</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($keuangans as $keuangan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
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
                            <td>{{ $keuangan->tanggal ? \Carbon\Carbon::parse($keuangan->tanggal)->format('d/m/Y') : '-' }}</td>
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
                            <td>
                                <a href="{{ route('keuangan.show', $keuangan) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('keuangan.edit', $keuangan) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('keuangan.destroy', $keuangan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
        </div>
    </div>
</div>
@endsection
