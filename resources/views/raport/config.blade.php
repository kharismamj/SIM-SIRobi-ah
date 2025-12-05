@extends('layouts.app')

@section('title', 'Konfigurasi Raport - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-gear me-2"></i>Konfigurasi Raport
    </h2>
    <a href="{{ route('raport.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>


<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Pengaturan Bobot Nilai & Deskripsi</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('raport.config.update') }}" method="POST" id="configForm">
            @csrf
            
            <div class="mb-4">
                <h5 class="mb-3">Judul Raport</h5>
                <div class="row">
                    <div class="col-md-12">
                        <label for="judul_raport" class="form-label">Judul Raport <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('judul_raport') is-invalid @enderror" 
                                  id="judul_raport" name="judul_raport" rows="3" required>{{ old('judul_raport', $config->judul_raport ?? "SISTEM INFORMASI SIROBI'AH\nRAPORT SISWA") }}</textarea>
                        @error('judul_raport')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Judul ini akan ditampilkan di bagian header raport. Gunakan baris baru untuk memisahkan baris (tekan Enter).</small>
                    </div>
                </div>
            </div>

            <hr>

            <div class="mb-4">
                <h5 class="mb-3">Bobot Nilai</h5>
                <p class="text-muted">Total bobot harus sama dengan 100%</p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="bobot_tugas" class="form-label">Bobot Tugas (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_tugas') is-invalid @enderror" 
                               id="bobot_tugas" name="bobot_tugas" 
                               value="{{ old('bobot_tugas', $config->bobot_tugas) }}" 
                               min="0" max="100" step="0.01" required onchange="calculateTotal()">
                        @error('bobot_tugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bobot_ulangan" class="form-label">Bobot Ulangan (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_ulangan') is-invalid @enderror" 
                               id="bobot_ulangan" name="bobot_ulangan" 
                               value="{{ old('bobot_ulangan', $config->bobot_ulangan) }}" 
                               min="0" max="100" step="0.01" required onchange="calculateTotal()">
                        @error('bobot_ulangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bobot_praktik" class="form-label">Bobot Praktik (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_praktik') is-invalid @enderror" 
                               id="bobot_praktik" name="bobot_praktik" 
                               value="{{ old('bobot_praktik', $config->bobot_praktik) }}" 
                               min="0" max="100" step="0.01" required onchange="calculateTotal()">
                        @error('bobot_praktik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bobot_uts" class="form-label">Bobot UTS (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_uts') is-invalid @enderror" 
                               id="bobot_uts" name="bobot_uts" 
                               value="{{ old('bobot_uts', $config->bobot_uts) }}" 
                               min="0" max="100" step="0.01" required onchange="calculateTotal()">
                        @error('bobot_uts')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bobot_uas" class="form-label">Bobot UAS (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('bobot_uas') is-invalid @enderror" 
                               id="bobot_uas" name="bobot_uas" 
                               value="{{ old('bobot_uas', $config->bobot_uas) }}" 
                               min="0" max="100" step="0.01" required onchange="calculateTotal()">
                        @error('bobot_uas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Bobot</label>
                        <input type="text" class="form-control" id="total_bobot" readonly 
                               style="font-weight: bold; font-size: 1.2rem;"
                               value="100.00">
                        <small class="text-muted" id="bobot_status">Total harus 100%</small>
                    </div>
                </div>
            </div>

            <hr>

            <div class="mb-4">
                <h5 class="mb-3">Deskripsi Nilai Otomatis</h5>
                <p class="text-muted mb-3">Deskripsi ini akan otomatis digunakan berdasarkan predikat nilai akhir siswa</p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="deskripsi_sangat_baik" class="form-label">
                            Deskripsi Nilai 90-100 (Predikat A - Sangat Baik)
                        </label>
                        <textarea class="form-control @error('deskripsi_sangat_baik') is-invalid @enderror" 
                                  id="deskripsi_sangat_baik" name="deskripsi_sangat_baik" rows="4"
                                  placeholder="Contoh: Siswa menunjukkan pemahaman yang sangat baik terhadap materi pelajaran...">{{ old('deskripsi_sangat_baik', $config->deskripsi_sangat_baik) }}</textarea>
                        @error('deskripsi_sangat_baik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="deskripsi_baik" class="form-label">
                            Deskripsi Nilai 80-89 (Predikat B - Baik)
                        </label>
                        <textarea class="form-control @error('deskripsi_baik') is-invalid @enderror" 
                                  id="deskripsi_baik" name="deskripsi_baik" rows="4"
                                  placeholder="Contoh: Siswa menunjukkan pemahaman yang baik terhadap materi pelajaran...">{{ old('deskripsi_baik', $config->deskripsi_baik) }}</textarea>
                        @error('deskripsi_baik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="deskripsi_cukup" class="form-label">
                            Deskripsi Nilai 70-79 (Predikat C - Cukup)
                        </label>
                        <textarea class="form-control @error('deskripsi_cukup') is-invalid @enderror" 
                                  id="deskripsi_cukup" name="deskripsi_cukup" rows="4"
                                  placeholder="Contoh: Siswa menunjukkan pemahaman yang cukup terhadap materi pelajaran...">{{ old('deskripsi_cukup', $config->deskripsi_cukup) }}</textarea>
                        @error('deskripsi_cukup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="deskripsi_kurang" class="form-label">
                            Deskripsi Nilai &lt; 70 (Predikat D/E - Kurang)
                        </label>
                        <textarea class="form-control @error('deskripsi_kurang') is-invalid @enderror" 
                                  id="deskripsi_kurang" name="deskripsi_kurang" rows="4"
                                  placeholder="Contoh: Siswa perlu meningkatkan pemahaman terhadap materi pelajaran...">{{ old('deskripsi_kurang', $config->deskripsi_kurang) }}</textarea>
                        @error('deskripsi_kurang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Informasi</h6>
                <ul class="mb-0">
                    <li>Total bobot semua komponen nilai harus sama dengan 100%</li>
                    <li>Deskripsi nilai akan otomatis digunakan saat generate raport berdasarkan predikat (A, B, C, D, E)</li>
                    <li>Judul raport akan ditampilkan di bagian header raport menggantikan teks default</li>
                </ul>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('raport.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lilac" id="submitBtn">
                    <i class="bi bi-save me-2"></i>Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function calculateTotal() {
        const bobotTugas = parseFloat(document.getElementById('bobot_tugas').value) || 0;
        const bobotUlangan = parseFloat(document.getElementById('bobot_ulangan').value) || 0;
        const bobotPraktik = parseFloat(document.getElementById('bobot_praktik').value) || 0;
        const bobotUts = parseFloat(document.getElementById('bobot_uts').value) || 0;
        const bobotUas = parseFloat(document.getElementById('bobot_uas').value) || 0;
        
        const total = bobotTugas + bobotUlangan + bobotPraktik + bobotUts + bobotUas;
        
        document.getElementById('total_bobot').value = total.toFixed(2) + '%';
        
        const statusElement = document.getElementById('bobot_status');
        const submitBtn = document.getElementById('submitBtn');
        
        if (Math.abs(total - 100) < 0.01) {
            statusElement.textContent = 'Total = 100% ✓';
            statusElement.className = 'text-success';
            document.getElementById('total_bobot').style.color = '#198754';
            submitBtn.disabled = false;
        } else {
            statusElement.textContent = `Total = ${total.toFixed(2)}% (harus 100%)`;
            statusElement.className = 'text-danger';
            document.getElementById('total_bobot').style.color = '#dc3545';
            submitBtn.disabled = true;
        }
    }
    
    // Calculate on page load
    document.addEventListener('DOMContentLoaded', function() {
        calculateTotal();
        
        // Prevent form submit if total is not 100%
        document.getElementById('configForm')?.addEventListener('submit', function(e) {
            const bobotTugas = parseFloat(document.getElementById('bobot_tugas').value) || 0;
            const bobotUlangan = parseFloat(document.getElementById('bobot_ulangan').value) || 0;
            const bobotPraktik = parseFloat(document.getElementById('bobot_praktik').value) || 0;
            const bobotUts = parseFloat(document.getElementById('bobot_uts').value) || 0;
            const bobotUas = parseFloat(document.getElementById('bobot_uas').value) || 0;
            
            const total = bobotTugas + bobotUlangan + bobotPraktik + bobotUts + bobotUas;
            
            if (Math.abs(total - 100) >= 0.01) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Total bobot harus sama dengan 100%. Silakan periksa kembali.',
                    confirmButtonColor: '#dc3545'
                });
                return false;
            }
        });
    });
</script>
@endpush
@endsection



