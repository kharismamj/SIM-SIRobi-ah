@extends('layouts.app')

@section('title', 'Detail Siswa - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-people me-2"></i>Detail Siswa
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Siswa</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">NISN</th>
                        <td>{{ $siswa->nisn }}</td>
                    </tr>
                    <tr>
                        <th>NISM</th>
                        <td>{{ $siswa->nism }}</td>
                    </tr>
                    <tr>
                        <th>NISPP</th>
                        <td>{{ $siswa->nispp }}</td>
                    </tr>
                    <tr>
                        <th>NIK</th>
                        <td>{{ $siswa->nik }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $siswa->nama }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <th>Tempat Lahir</th>
                        <td>{{ $siswa->tempat_lahir }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Diterima</th>
                        <td>{{ $siswa->tanggal_diterima ? \Carbon\Carbon::parse($siswa->tanggal_diterima)->format('d F Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Umur</th>
                        <td>
                            @if($siswa->tanggal_lahir)
                                {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->age }} tahun
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Provinsi</th>
                        <td>{{ $siswa->prov ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kabupaten/Kota</th>
                        <td>{{ $siswa->kab_ko ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $siswa->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>{{ $siswa->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nama Ayah</th>
                        <td>{{ $siswa->nama_ayah }}</td>
                    </tr>
                    <tr>
                        <th>Nama Ibu</th>
                        <td>{{ $siswa->nama_ibu }}</td>
                    </tr>
                    <tr>
                        <th>Alergi</th>
                        <td>{{ $siswa->alergi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Penyakit Bawaan</th>
                        <td>{{ $siswa->penyakit_bawaan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $siswa->created_at ? $siswa->created_at->format('d F Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection





