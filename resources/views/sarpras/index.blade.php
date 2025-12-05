@extends('layouts.app')

@section('title', 'Sarana & Prasarana - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-box-seam me-2"></i>Sarana & Prasarana
    </h2>
    @if(Auth::user()->canEdit())
        <a href="{{ route('sarpras.create') }}" class="btn btn-lilac">
            <i class="bi bi-plus-circle me-2"></i>Tambah Data
        </a>
    @endif
</div>


<!-- Filter Card -->
<div class="card card-lilac mb-4">
    <div class="card-lilac-header">
        <h5 class="mb-0">
            <i class="bi bi-funnel me-2"></i>Filter Pencarian
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('sarpras.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                    value="{{ request('nama_barang') }}" placeholder="Cari nama barang...">
            </div>
            <div class="col-md-2">
                <label for="kode_inventaris" class="form-label">Kode Inventaris</label>
                <input type="text" class="form-control" id="kode_inventaris" name="kode_inventaris"
                    value="{{ request('kode_inventaris') }}" placeholder="Cari kode...">
            </div>
            <div class="col-md-2">
                <label for="kondisi" class="form-label">Kondisi</label>
                <select class="form-select" id="kondisi" name="kondisi">
                    <option value="">Semua Kondisi</option>
                    <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Rusak Ringan" {{ request('kondisi') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="Rusak Berat" {{ request('kondisi') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi"
                    value="{{ request('lokasi') }}" placeholder="Cari lokasi...">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
                <a href="{{ route('sarpras.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise me-2"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>
<div class="card card-lilac">
    <div class="table-responsive">
        <table class="table table-lilac table-hover mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Inventaris</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sarpras as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_inventaris }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>
                        @if ($item->kondisi == 'Baik')
                        <span class="badge bg-success">{{ $item->kondisi }}</span>
                        @elseif ($item->kondisi == 'Rusak Ringan')
                        <span class="badge bg-warning">{{ $item->kondisi }}</span>
                        @else
                        <span class="badge bg-danger">{{ $item->kondisi }}</span>
                        @endif
                    </td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ Str::limit($item->keterangan, 30) ?? '-' }}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('sarpras.show', $item->id) }}" class="btn btn-outline-info" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(Auth::user()->canEdit())
                                <a href="{{ route('sarpras.edit', $item->id) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('sarpras.destroy', $item->id) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 2rem; color: #ccc;"></i>
                        <p class="text-muted mt-2">Tidak ada data sarana dan prasarana.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body border-top">
    </div>
</div>
@endsection