@extends('layouts.app')

@section('title', 'Edit Raport - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Raport
    </h2>
    <div class="d-flex gap-2">
        <form action="{{ route('raport.regenerate', $raport) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin me-regenerate nilai dari data tugas terbaru? Nilai UTS dan UAS yang sudah diinput akan tetap dipertahankan.')">
            @csrf
            <button type="submit" class="btn btn-warning text-white">
                <i class="bi bi-arrow-clockwise me-2"></i>Regenerate Nilai dari Tugas
            </button>
        </form>
        <a href="{{ route('raport.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Raport</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('raport.update', $raport) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Siswa</label>
                    <input type="text" class="form-control" value="{{ $raport->siswa->nama }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" value="{{ $raport->kelas->nama_kelas }}" readonly>
                </div>
                <div class="col-md-4">
                    <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                    <select class="form-select @error('semester') is-invalid @enderror" 
                            id="semester" name="semester" required>
                        <option value="Ganjil" {{ old('semester', $raport->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('semester', $raport->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('tahun_ajaran') is-invalid @enderror" 
                           id="tahun_ajaran" name="tahun_ajaran" 
                           value="{{ old('tahun_ajaran', $raport->tahun_ajaran) }}" required>
                    @error('tahun_ajaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_raport" class="form-label">Tanggal Raport <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_raport') is-invalid @enderror" 
                           id="tanggal_raport" name="tanggal_raport" 
                           value="{{ old('tanggal_raport', $raport->tanggal_raport) }}" required>
                    @error('tanggal_raport')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Nilai Mata Pelajaran</h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Tugas</th>
                            <th>Ulangan</th>
                            <th>Praktik</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($raport->nilai as $nilai)
                            <tr>
                                <td>{{ $nilai->mapel->nama_mapel }}</td>
                                <td class="text-center">{{ $nilai->nilai_tugas ? number_format($nilai->nilai_tugas, 2) : '-' }}</td>
                                <td class="text-center">{{ $nilai->nilai_ulangan ? number_format($nilai->nilai_ulangan, 2) : '-' }}</td>
                                <td class="text-center">{{ $nilai->nilai_praktik ? number_format($nilai->nilai_praktik, 2) : '-' }}</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="nilai[{{ $nilai->mapel_id }}][nilai_uts]" 
                                           value="{{ $nilai->nilai_uts }}" 
                                           min="0" max="100" step="0.01">
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="nilai[{{ $nilai->mapel_id }}][nilai_uas]" 
                                           value="{{ $nilai->nilai_uas }}" 
                                           min="0" max="100" step="0.01">
                                </td>
                                <td class="text-center">
                                    <strong>{{ $nilai->nilai_akhir ? number_format($nilai->nilai_akhir, 2) : '-' }}</strong>
                                </td>
                                <td class="text-center">
                                    @if($nilai->predikat)
                                        <span class="badge bg-{{ $nilai->predikat == 'A' ? 'success' : ($nilai->predikat == 'B' ? 'info' : ($nilai->predikat == 'C' ? 'warning' : 'danger')) }}">
                                            {{ $nilai->predikat }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <hr>

            <div class="mb-3">
                <label for="catatan_wali_kelas" class="form-label">Catatan Wali Kelas</label>
                <textarea class="form-control @error('catatan_wali_kelas') is-invalid @enderror" 
                          id="catatan_wali_kelas" name="catatan_wali_kelas" rows="3">{{ old('catatan_wali_kelas', $raport->catatan_wali_kelas) }}</textarea>
                @error('catatan_wali_kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="saran" class="form-label">Saran</label>
                <textarea class="form-control @error('saran') is-invalid @enderror" 
                          id="saran" name="saran" rows="3">{{ old('saran', $raport->saran) }}</textarea>
                @error('saran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('raport.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection




