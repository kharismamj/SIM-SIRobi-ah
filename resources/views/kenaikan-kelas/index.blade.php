@extends('layouts.app')

@section('title', 'Kenaikan Kelas - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-arrow-up-circle me-2"></i>Kenaikan Kelas
    </h2>
</div>


<div class="row">
    @foreach($kelas as $k)
        <div class="col-md-6 mb-4">
            <div class="card card-lilac">
                <div class="card-lilac-header">
                    <h5 class="mb-0">{{ $k->nama_kelas }}</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">
                        <strong>Jumlah Siswa Aktif:</strong> {{ $k->siswa->count() }} siswa
                    </p>
                    
                    @if($k->siswa->count() > 0)
                        @if($k->tingkat == 9)
                            <div class="alert alert-warning mb-3">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Kelas 9:</strong> Siswa kelas 9 tidak dapat dinaikkan kelas. Silakan luluskan siswa melalui menu <a href="{{ route('alumni.create') }}" class="alert-link">Alumni</a>.
                            </div>
                        @else
                            <form action="{{ route('kenaikan-kelas.naik-kelas-bulk') }}" method="POST" class="mb-3" onsubmit="return confirm('Yakin ingin menaikkan semua siswa dari kelas {{ $k->nama_kelas }}?')">
                                @csrf
                                <input type="hidden" name="kelas_asal_id" value="{{ $k->id }}">
                                <div class="row g-2">
                                    <div class="col-md-8">
                                        <select class="form-select" name="kelas_tujuan_id" required>
                                            <option value="">Pilih Kelas Tujuan</option>
                                            @foreach($kelas as $kelasTujuan)
                                                @if($kelasTujuan->id != $k->id)
                                                    @if($k->tingkat == 7 && ($kelasTujuan->tingkat == 8 || $kelasTujuan->tingkat == 9))
                                                        <option value="{{ $kelasTujuan->id }}">{{ $kelasTujuan->nama_kelas }}</option>
                                                    @elseif($k->tingkat == 8 && $kelasTujuan->tingkat == 9)
                                                        <option value="{{ $kelasTujuan->id }}">{{ $kelasTujuan->nama_kelas }}</option>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-lilac w-100">
                                            <i class="bi bi-arrow-up me-2"></i>Naikkan Semua
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endif
                        
                        @if($k->tingkat != 9)
                            <hr>
                            
                            <form action="{{ route('kenaikan-kelas.naik-kelas') }}" method="POST" id="formKenaikan{{ $k->id }}">
                                @csrf
                                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light sticky-top">
                                            <tr>
                                                <th width="30">
                                                    <input type="checkbox" class="form-check-input" onchange="toggleAll(this, '{{ $k->id }}')">
                                                </th>
                                                <th>NISN</th>
                                                <th>Nama</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($k->siswa as $siswa)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="form-check-input checkbox-{{ $k->id }}" 
                                                               name="siswa_id[]" value="{{ $siswa->id }}">
                                                    </td>
                                                    <td>{{ $siswa->nisn }}</td>
                                                    <td>{{ $siswa->nama }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    <div class="row g-2">
                                        <div class="col-md-8">
                                            <select class="form-select" name="kelas_tujuan_id" required>
                                                <option value="">Pilih Kelas Tujuan</option>
                                                @foreach($kelas as $kelasTujuan)
                                                    @if($kelasTujuan->id != $k->id)
                                                        @if($k->tingkat == 7 && ($kelasTujuan->tingkat == 8 || $kelasTujuan->tingkat == 9))
                                                            <option value="{{ $kelasTujuan->id }}">{{ $kelasTujuan->nama_kelas }}</option>
                                                        @elseif($k->tingkat == 8 && $kelasTujuan->tingkat == 9)
                                                            <option value="{{ $kelasTujuan->id }}">{{ $kelasTujuan->nama_kelas }}</option>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-lilac w-100" onclick="return validateSelection('{{ $k->id }}')">
                                                <i class="bi bi-arrow-up me-2"></i>Naikkan Terpilih
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>Tidak ada siswa aktif di kelas ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

@push('scripts')
<script>
function toggleAll(checkbox, kelasId) {
    const checkboxes = document.querySelectorAll('.checkbox-' + kelasId);
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
}

function validateSelection(kelasId) {
    const checkboxes = document.querySelectorAll('.checkbox-' + kelasId + ':checked');
    if (checkboxes.length === 0) {
        alert('Pilih minimal satu siswa untuk dinaikkan kelasnya.');
        return false;
    }
    return confirm('Yakin ingin menaikkan ' + checkboxes.length + ' siswa yang dipilih?');
}
</script>
@endpush
@endsection

