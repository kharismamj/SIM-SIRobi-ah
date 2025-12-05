@extends('layouts.app')

@section('title', 'Edit Jadwal - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi bi-pencil me-2"></i>Edit Jadwal</h2>
    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
</div>
<div class="card card-lilac">
    <div class="card-lilac-header"><h5 class="mb-0">Form Edit Jadwal</h5></div>
    <div class="card-body">
        <form action="{{ route('jadwal.update', $jadwal) }}" method="POST">
            @csrf @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6"><label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                    <select class="form-select @error('kelas_id') is-invalid @enderror" id="kelas_id" name="kelas_id" required>
                        <option value="">Pilih Kelas</option>
                        @foreach($kelas as $k)<option value="{{ $k->id }}" {{ old('kelas_id', $jadwal->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>@endforeach
                    </select>
                    @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6"><label for="mapel_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('mapel_id') is-invalid @enderror" id="mapel_id" name="mapel_id" required>
                        <option value="">Pilih Mapel</option>
                        @foreach($mapels as $m)
                            @if($m->guru_id && $m->guru)
                                <option value="{{ $m->id }}" 
                                    data-guru-id="{{ $m->guru_id }}"
                                    {{ old('mapel_id', $jadwal->mapel_id) == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama_mapel }} - {{ $m->guru->nama }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @error('mapel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><label for="guru_id" class="form-label">Guru <span class="text-danger">*</span></label>
                    <select class="form-select @error('guru_id') is-invalid @enderror" id="guru_id" name="guru_id" required>
                        <option value="">Pilih Guru (akan terisi otomatis saat memilih mapel)</option>
                        @foreach($gurus as $g)<option value="{{ $g->id }}" {{ old('guru_id', $jadwal->guru_id) == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>@endforeach
                    </select>
                    @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6"><label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                    <select class="form-select @error('hari') is-invalid @enderror" id="hari" name="hari" required>
                        <option value="">Pilih Hari</option>
                        <option value="Senin" {{ old('hari', $jadwal->hari) == 'Senin' ? 'selected' : '' }}>Senin</option>
                        <option value="Selasa" {{ old('hari', $jadwal->hari) == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="Rabu" {{ old('hari', $jadwal->hari) == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="Kamis" {{ old('hari', $jadwal->hari) == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="Jumat" {{ old('hari', $jadwal->hari) == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="Sabtu" {{ old('hari', $jadwal->hari) == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                    </select>
                    @error('hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                    <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jam_mulai) }}" required>
                    @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6"><label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                    <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', $jadwal->jam_selesai) }}" required>
                    @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac"><i class="bi bi-save me-2"></i>Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapelSelect = document.getElementById('mapel_id');
    const guruSelect = document.getElementById('guru_id');
    
    mapelSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const guruId = selectedOption.getAttribute('data-guru-id');
        
        if (guruId) {
            guruSelect.value = guruId;
        } else {
            guruSelect.value = '';
        }
    });
    
    // Auto-fill guru if mapel is pre-selected
    if (mapelSelect.value) {
        const selectedOption = mapelSelect.options[mapelSelect.selectedIndex];
        const guruId = selectedOption.getAttribute('data-guru-id');
        if (guruId) {
            guruSelect.value = guruId;
        }
    }
});
</script>
@endpush
@endsection





