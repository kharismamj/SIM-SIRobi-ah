@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Detail Kurikulum - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-folder2-open me-2"></i>Detail Kurikulum
    </h2>
    <div class="d-flex gap-2">
        <a href="{{ route('kurikulum.edit', $kurikulum) }}" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
        <a href="{{ route('kurikulum.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card card-lilac">
            <div class="card-lilac-header">
                <h5 class="mb-0">Informasi Kurikulum</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Jenis</th>
                        <td>
                            <span class="badge bg-info">{{ $kurikulum->jenis }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Nama Berkas</th>
                        <td><strong>{{ $kurikulum->nama_berkas }}</strong></td>
                    </tr>
                    <tr>
                        <th>File</th>
                        <td>
                            @if($kurikulum->file)
                                <a href="{{ route('kurikulum.download', $kurikulum->id) }}" class="btn btn-outline-primary">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i>Download File
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $kurikulum->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $kurikulum->created_at ? $kurikulum->created_at->format('d F Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

