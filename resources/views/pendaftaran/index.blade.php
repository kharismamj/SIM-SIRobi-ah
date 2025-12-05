@extends('layouts.app')

@section('title', 'Data Pendaftaran - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-clipboard-check me-2"></i>Data Pendaftaran Online
    </h2>
</div>


<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Daftar Pendaftaran</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Jenis Pendaftaran</th>
                        <th>Kelas Daftar</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftaran as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->jenis_kelamin }}</td>
                            <td>{{ $p->jenis_pendaftaran }}</td>
                            <td>{{ $p->kelas_daftar ? 'Kelas ' . $p->kelas_daftar : '-' }}</td>
                            <td>{{ $p->no_hp_ayah ?? ($p->no_hp_ibu ?? '-') }}</td>
                            <td>
                                @if($p->status == 'Baru')
                                    <span class="badge bg-primary">Baru</span>
                                @elseif($p->status == 'Diverifikasi')
                                    <span class="badge bg-info">Diverifikasi</span>
                                @elseif($p->status == 'Diterima')
                                    <span class="badge bg-success">Diterima</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>{{ $p->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('pendaftaran.show', $p->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('pendaftaran.edit', $p->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('pendaftaran.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data pendaftaran</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

