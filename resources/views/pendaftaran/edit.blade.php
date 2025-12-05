@extends('layouts.app')

@section('title', 'Edit Pendaftaran - SIRobi\'ah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);">
        <i class="bi bi-pencil me-2"></i>Edit Pendaftaran
    </h2>
    <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card card-lilac">
    <div class="card-lilac-header">
        <h5 class="mb-0">Form Edit Pendaftaran</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pendaftaran.update', $pendaftaran->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Data Calon Siswa -->
            <h5 class="mb-3" style="color: var(--lilac-400);">Data Calon Siswa</h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                           id="nama" name="nama" value="{{ old('nama', $pendaftaran->nama) }}" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="nisn" class="form-label">NISN <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                           id="nisn" name="nisn" value="{{ old('nisn', $pendaftaran->nisn) }}" required>
                    @error('nisn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nik') is-invalid @enderror" 
                           id="nik" name="nik" value="{{ old('nik', $pendaftaran->nik) }}" required>
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                            id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                           id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}" required>
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                           id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir) }}" required>
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                              id="alamat" name="alamat" rows="3" required>{{ old('alamat', $pendaftaran->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="alergi" class="form-label">Alergi</label>
                    <textarea class="form-control @error('alergi') is-invalid @enderror" 
                              id="alergi" name="alergi" rows="2">{{ old('alergi', $pendaftaran->alergi) }}</textarea>
                    @error('alergi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Kosongkan jika tidak ada alergi</small>
                </div>
                <div class="col-md-6">
                    <label for="penyakit_bawaan" class="form-label">Penyakit Bawaan</label>
                    <textarea class="form-control @error('penyakit_bawaan') is-invalid @enderror" 
                              id="penyakit_bawaan" name="penyakit_bawaan" rows="2">{{ old('penyakit_bawaan', $pendaftaran->penyakit_bawaan) }}</textarea>
                    @error('penyakit_bawaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Kosongkan jika tidak ada penyakit bawaan</small>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="ukuran_seragam" class="form-label">Ukuran Seragam</label>
                    <select class="form-select @error('ukuran_seragam') is-invalid @enderror" 
                            id="ukuran_seragam" name="ukuran_seragam">
                        <option value="">Pilih Ukuran</option>
                        <option value="XS" {{ old('ukuran_seragam', $pendaftaran->ukuran_seragam) == 'XS' ? 'selected' : '' }}>XS (Extra Small)</option>
                        <option value="S" {{ old('ukuran_seragam', $pendaftaran->ukuran_seragam) == 'S' ? 'selected' : '' }}>S (Small)</option>
                        <option value="M" {{ old('ukuran_seragam', $pendaftaran->ukuran_seragam) == 'M' ? 'selected' : '' }}>M (Medium)</option>
                        <option value="L" {{ old('ukuran_seragam', $pendaftaran->ukuran_seragam) == 'L' ? 'selected' : '' }}>L (Large)</option>
                        <option value="XL" {{ old('ukuran_seragam', $pendaftaran->ukuran_seragam) == 'XL' ? 'selected' : '' }}>XL (Extra Large)</option>
                        <option value="XXL" {{ old('ukuran_seragam', $pendaftaran->ukuran_seragam) == 'XXL' ? 'selected' : '' }}>XXL (Extra Extra Large)</option>
                        <option value="XXXL" {{ old('ukuran_seragam', $pendaftaran->ukuran_seragam) == 'XXXL' ? 'selected' : '' }}>XXXL (Triple Extra Large)</option>
                    </select>
                    @error('ukuran_seragam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tau MTs/Ponpes Robi'ah dari mana? <span class="text-danger">*</span></label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana1" value="Media Sosial" {{ old('tau_dari_mana', $pendaftaran->tau_dari_mana) == 'Media Sosial' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="tau_dari_mana1">
                                    Media Sosial
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana2" value="Teman/Keluarga" {{ old('tau_dari_mana', $pendaftaran->tau_dari_mana) == 'Teman/Keluarga' ? 'checked' : '' }}>
                                <label class="form-check-label" for="tau_dari_mana2">
                                    Teman/Keluarga
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana3" value="Brosur/Spanduk" {{ old('tau_dari_mana', $pendaftaran->tau_dari_mana) == 'Brosur/Spanduk' ? 'checked' : '' }}>
                                <label class="form-check-label" for="tau_dari_mana3">
                                    Brosur/Spanduk
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana4" value="Lainnya" {{ old('tau_dari_mana', $pendaftaran->tau_dari_mana) == 'Lainnya' ? 'checked' : '' }}>
                                <label class="form-check-label" for="tau_dari_mana4">
                                    Lainnya
                                </label>
                            </div>
                        </div>
                    </div>
                    @error('tau_dari_mana')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Data Orang Tua -->
            <h5 class="mb-3 mt-4" style="color: var(--lilac-400);">Data Orang Tua</h5>
            <div class="row mb-3">
                <div class="col-md-12">
                    <h6 class="text-muted">Ayah</h6>
                </div>
                <div class="col-md-4">
                    <label for="nama_ayah" class="form-label">Nama Ayah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_ayah') is-invalid @enderror" 
                           id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah', $pendaftaran->nama_ayah) }}" required>
                    @error('nama_ayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                    <input type="text" class="form-control @error('pekerjaan_ayah') is-invalid @enderror" 
                           id="pekerjaan_ayah" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $pendaftaran->pekerjaan_ayah) }}">
                    @error('pekerjaan_ayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="no_hp_ayah" class="form-label">No. HP Ayah</label>
                    <input type="text" class="form-control @error('no_hp_ayah') is-invalid @enderror" 
                           id="no_hp_ayah" name="no_hp_ayah" value="{{ old('no_hp_ayah', $pendaftaran->no_hp_ayah) }}">
                    @error('no_hp_ayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <h6 class="text-muted">Ibu</h6>
                </div>
                <div class="col-md-4">
                    <label for="nama_ibu" class="form-label">Nama Ibu <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror" 
                           id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $pendaftaran->nama_ibu) }}" required>
                    @error('nama_ibu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                    <input type="text" class="form-control @error('pekerjaan_ibu') is-invalid @enderror" 
                           id="pekerjaan_ibu" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $pendaftaran->pekerjaan_ibu) }}">
                    @error('pekerjaan_ibu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="no_hp_ibu" class="form-label">No. HP Ibu</label>
                    <input type="text" class="form-control @error('no_hp_ibu') is-invalid @enderror" 
                           id="no_hp_ibu" name="no_hp_ibu" value="{{ old('no_hp_ibu', $pendaftaran->no_hp_ibu) }}">
                    @error('no_hp_ibu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Data Pendaftaran -->
            <h5 class="mb-3 mt-4" style="color: var(--lilac-400);">Data Pendaftaran</h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jenis_pendaftaran" class="form-label">Jenis Pendaftaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_pendaftaran') is-invalid @enderror" 
                            id="jenis_pendaftaran" name="jenis_pendaftaran" required onchange="toggleKelasDaftar()">
                        <option value="">Pilih</option>
                        <option value="MTS" {{ old('jenis_pendaftaran', $pendaftaran->jenis_pendaftaran) == 'MTS' ? 'selected' : '' }}>MTS</option>
                        <option value="Takhasus" {{ old('jenis_pendaftaran', $pendaftaran->jenis_pendaftaran) == 'Takhasus' ? 'selected' : '' }}>Takhasus</option>
                    </select>
                    @error('jenis_pendaftaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                    <input type="text" class="form-control @error('asal_sekolah') is-invalid @enderror" 
                           id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}">
                    @error('asal_sekolah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3" id="kelas_daftar_row">
                <div class="col-md-6">
                    <label for="kelas_daftar" class="form-label">Kelas yang Didaftarkan <span class="text-danger">*</span></label>
                    <select class="form-select @error('kelas_daftar') is-invalid @enderror" 
                            id="kelas_daftar" name="kelas_daftar">
                        <option value="">Pilih</option>
                        <option value="7" {{ old('kelas_daftar', $pendaftaran->kelas_daftar) == '7' ? 'selected' : '' }}>Kelas 7</option>
                        <option value="8" {{ old('kelas_daftar', $pendaftaran->kelas_daftar) == '8' ? 'selected' : '' }}>Kelas 8</option>
                        <option value="9" {{ old('kelas_daftar', $pendaftaran->kelas_daftar) == '9' ? 'selected' : '' }}>Kelas 9</option>
                    </select>
                    @error('kelas_daftar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status" name="status" required>
                        <option value="Baru" {{ old('status', $pendaftaran->status) == 'Baru' ? 'selected' : '' }}>Baru</option>
                        <option value="Diverifikasi" {{ old('status', $pendaftaran->status) == 'Diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                        <option value="Diterima" {{ old('status', $pendaftaran->status) == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="Ditolak" {{ old('status', $pendaftaran->status) == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                </div>

            <div class="mb-3">
                <label for="catatan_admin" class="form-label">Catatan Admin</label>
                <textarea class="form-control @error('catatan_admin') is-invalid @enderror" 
                          id="catatan_admin" name="catatan_admin" rows="3">{{ old('catatan_admin', $pendaftaran->catatan_admin) }}</textarea>
                @error('catatan_admin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Upload Dokumen -->
            <h5 class="mb-3 mt-4" style="color: var(--lilac-400);">Upload Dokumen</h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="jenis_pendaftaran" class="form-label">Jenis Pendaftaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('jenis_pendaftaran') is-invalid @enderror" 
                            id="jenis_pendaftaran" name="jenis_pendaftaran" required>
                        <option value="MTS" {{ old('jenis_pendaftaran', $pendaftaran->jenis_pendaftaran) == 'MTS' ? 'selected' : '' }}>MTS</option>
                        <option value="Takhasus" {{ old('jenis_pendaftaran', $pendaftaran->jenis_pendaftaran) == 'Takhasus' ? 'selected' : '' }}>Takhasus</option>
                    </select>
                    @error('jenis_pendaftaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label for="bukti_transfer_pendaftaran" class="form-label">Bukti Transfer Pendaftaran</label>
                    @if($pendaftaran->bukti_transfer_pendaftaran)
                        <div class="mb-2">
                            <img src="{{ Storage::url($pendaftaran->bukti_transfer_pendaftaran) }}" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 200px;">
                            <p class="text-muted small mt-1">Gambar saat ini</p>
                        </div>
                    @endif
                    <input type="file" class="form-control @error('bukti_transfer_pendaftaran') is-invalid @enderror" 
                           id="bukti_transfer_pendaftaran" name="bukti_transfer_pendaftaran" accept="image/*" onchange="previewImage(this, 'preview-bukti')">
                    @error('bukti_transfer_pendaftaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                    <img id="preview-bukti" class="img-fluid rounded mt-2" style="max-height: 200px; display: none;" alt="Preview">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-end">
                <button type="submit" class="btn btn-lilac">
                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

    <script>
        function toggleKelasDaftar() {
            const jenisPendaftaran = document.getElementById('jenis_pendaftaran').value;
            const kelasDaftarRow = document.getElementById('kelas_daftar_row');
            const kelasDaftar = document.getElementById('kelas_daftar');
            
            if (jenisPendaftaran === 'Takhasus') {
                kelasDaftarRow.style.display = 'none';
                kelasDaftar.removeAttribute('required');
                kelasDaftar.value = '';
            } else {
                kelasDaftarRow.style.display = 'block';
                kelasDaftar.setAttribute('required', 'required');
            }
        }

        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }

        // Check on page load
        document.addEventListener('DOMContentLoaded', function() {
            const jenisPendaftaran = document.getElementById('jenis_pendaftaran').value;
            if (jenisPendaftaran === 'Takhasus') {
                toggleKelasDaftar();
            }
        });
    </script>
@endsection

