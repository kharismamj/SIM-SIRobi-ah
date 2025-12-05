@extends('layouts.app')

@section('title', 'Data Mutasi Siswa - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-arrow-left-right me-2"></i>Data Mutasi Siswa
    </h2>
    <div class="d-flex gap-2">
        @if(Auth::user()->canEdit())
            <a href="{{ route('mutasi.create') }}" class="btn btn-lilac">
                <i class="bi bi-plus-circle me-2"></i>Tambah Mutasi
            </a>
        @endif
    </div>
</div>

@push('scripts')
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let htmlContent = '{{ session('success') }}';
        @if(session('mutasi_id'))
            htmlContent += '<br><br><a href="{{ route('mutasi.cetak-surat', session('mutasi_id')) }}" class="btn btn-sm btn-light" target="_blank" style="text-decoration: none;"><i class="bi bi-printer me-2"></i>Cetak Surat Keterangan</a>';
        @endif
        
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            html: htmlContent,
            confirmButtonColor: '#B48EAD',
            timer: 5000,
            timerProgressBar: true,
            showConfirmButton: true
        });
    });
</script>
@endif
@endpush

<div class="card card-lilac">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-lilac">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Kelas Terakhir</th>
                        <th>Jenis Mutasi</th>
                        <th>Sekolah Tujuan</th>
                        <th>Alasan Pindah</th>
                        <th>Tanggal Mutasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutasis as $mutasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mutasi->siswa->nisn }}</td>
                            <td>{{ $mutasi->siswa->nama }}</td>
                            <td>{{ $mutasi->kelas_terakhir_nama ?? ($mutasi->kelasTerakhir->nama_kelas ?? '-') }}</td>
                            <td>
                                <span class="badge bg-{{ $mutasi->jenis_mutasi == 'Mutasi Keluar' ? 'danger' : 'warning' }}">
                                    {{ $mutasi->jenis_mutasi }}
                                </span>
                            </td>
                            <td>{{ $mutasi->sekolah_tujuan ?? '-' }}</td>
                            <td>{{ $mutasi->alasan_pindah ?? '-' }}</td>
                            <td>{{ $mutasi->tanggal_mutasi ? \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d F Y') : '-' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('mutasi.show', $mutasi->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('mutasi.cetak-surat', $mutasi->id) }}" class="btn btn-sm btn-success text-white" title="Cetak Surat" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    @php
                                        $tanggalMutasi = $mutasi->tanggal_mutasi ? \Carbon\Carbon::parse($mutasi->tanggal_mutasi) : null;
                                        $bisaDibatalkan = $tanggalMutasi && $tanggalMutasi->diffInDays(now()) <= 7;
                                    @endphp
                                    @if($bisaDibatalkan && Auth::user()->canEdit())
                                        <form action="{{ route('mutasi.destroy', $mutasi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membatalkan mutasi? Status siswa akan dikembalikan menjadi Aktif.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-warning text-white" title="Batalkan Mutasi">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </form>
                                    @elseif(!$bisaDibatalkan)
                                        <button type="button" class="btn btn-sm btn-secondary" title="Mutasi sudah lebih dari 7 hari, tidak dapat dibatalkan" disabled>
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Data Kosong</strong> - Belum ada data mutasi siswa.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

