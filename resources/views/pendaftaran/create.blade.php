<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Online - MTs Robi'ah</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mts.png') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --lilac-soft: #D8BFD8;
            --lilac-dark: #7A4988;
            --lilac-medium: #C8A2C8;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header-section {
            background: linear-gradient(135deg, var(--lilac-dark) 0%, var(--lilac-medium) 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }

        .form-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .form-section {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .btn-pendaftaran-type {
            background-color: var(--lilac-dark);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            width: 100%;
            max-width: 400px;
        }

        .btn-pendaftaran-type:hover,
        .btn-pendaftaran-type.active {
            background-color: var(--lilac-medium);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-pendaftaran-type i {
            font-size: 1.5rem;
            margin-right: 0.5rem;
        }

        .info-section {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .info-section h5 {
            color: var(--lilac-dark);
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .info-section ul {
            list-style: none;
            padding-left: 0;
        }

        .info-section ul li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .info-section ul li:before {
            content: "✓ ";
            color: var(--lilac-dark);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .biaya-image {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .biaya-bulanan-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid #eee;
        }

        .biaya-bulanan-item:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--lilac-dark);
        }

        .btn-submit {
            background-color: var(--lilac-dark);
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background-color: var(--lilac-medium);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .required {
            color: red;
        }

        .image-preview {
            max-width: 100%;
            max-height: 300px;
            margin-top: 10px;
            border: 2px dashed #ddd;
            padding: 10px;
            border-radius: 5px;
        }

        .whatsapp-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25D366;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .whatsapp-btn:hover {
            background-color: #20BA5A;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.4);
            color: white;
        }

        .whatsapp-btn i {
            font-size: 1.5rem;
        }

        #formDataPendaftaran {
            display: none;
        }

        #formDataPendaftaran.show {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-section">
        <div class="container">
            <div class="text-center">
                <h1><i class="bi bi-clipboard-check me-2"></i>Pendaftaran Online</h1>
                <p class="mb-0">Madrasah Tsanawiyah Robi'ah</p>
            </div>
        </div>
    </div>

    <div class="container form-container">


        <!-- Informasi: Syarat, Biaya, Biaya Bulanan -->
        <div class="row mb-4">
            <!-- Syarat Pendaftaran -->
            <div class="col-md-4">
                <div class="info-section">
                    <h5>Syarat-Syarat Pendaftaran:</h5>
                    <ul>
                        <li>Mengisi Formulir Pendaftaran</li>
                        <li>Menyerahkan Fotocopy Akte Kelahiran</li>
                        <li>Menyerahkan Fotocopy Kartu Keluarga</li>
                        <li>Menyerahkan Fotocopy KTP Orang Tua</li>
                        <li>Menyerahkan Fotocopy BPJS (bagi yang punya)</li>
                        <li>Menyerahkan Fotocopy KIP (bagi yang punya)</li>
                    </ul>
                    
                    <h5 class="mt-4">Biaya Pendaftaran:</h5>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Gelombang I</span>
                            <span><strong>Rp 150.000</strong></span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Gelombang II</span>
                            <span><strong>Rp 200.000</strong></span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Gelombang III</span>
                            <span><strong>Rp 250.000</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Biaya -->
            <div class="col-md-4">
                <div class="info-section">
                    <h5>Biaya:</h5>
                    @if($profilSekolah && $profilSekolah->gambar_biaya)
                        <img src="{{ Storage::url($profilSekolah->gambar_biaya) }}" alt="Biaya Pendaftaran" class="biaya-image">
                    @else
                        <p class="text-muted">Gambar biaya akan ditampilkan di sini</p>
                    @endif
                </div>
            </div>

            <!-- Biaya Bulanan -->
            <div class="col-md-4">
                <div class="info-section">
                    <h5>Biaya Bulanan MTS:</h5>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Makan</span>
                            <span>500.000</span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Laundry</span>
                            <span>150.000</span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Administrasi Pondok Dan Sekolah</span>
                            <span>200.000</span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>TOTAL</span>
                            <span><strong>850.000</strong></span>
                        </div>
                    </div>

                    <h5 class="mt-4">Biaya Bulanan Takhasus:</h5>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Makan</span>
                            <span>500.000</span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Laundry</span>
                            <span>100.000</span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>Administrasi Pondok</span>
                            <span>100.000</span>
                        </div>
                    </div>
                    <div class="biaya-bulanan-item">
                        <div class="d-flex justify-content-between">
                            <span>TOTAL</span>
                            <span><strong>700.000</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Data Pendaftaran -->
        <form id="formDataPendaftaran" action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data" class="show">
            @csrf

            <!-- Data Calon Siswa -->
            <div class="form-section">
                <h4><i class="bi bi-person me-2"></i>Data Calon Siswa</h4>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama" class="form-label">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="nisn" class="form-label">NISN <span class="required">*</span></label>
                        <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                               id="nisn" name="nisn" value="{{ old('nisn') }}" required>
                        @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="nik" class="form-label">NIK <span class="required">*</span></label>
                        <input type="text" class="form-control @error('nik') is-invalid @enderror" 
                               id="nik" name="nik" value="{{ old('nik') }}" required>
                        @error('nik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="required">*</span></label>
                        <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="required">*</span></label>
                        <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                               id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>
                        @error('tempat_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="required">*</span></label>
                        <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                               id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                        @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="alamat" class="form-label">Alamat <span class="required">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="alergi" class="form-label">Alergi</label>
                        <textarea class="form-control @error('alergi') is-invalid @enderror" 
                                  id="alergi" name="alergi" rows="2">{{ old('alergi') }}</textarea>
                        @error('alergi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Kosongkan jika tidak ada alergi</small>
                    </div>
                    <div class="col-md-6">
                        <label for="penyakit_bawaan" class="form-label">Penyakit Bawaan</label>
                        <textarea class="form-control @error('penyakit_bawaan') is-invalid @enderror" 
                                  id="penyakit_bawaan" name="penyakit_bawaan" rows="2">{{ old('penyakit_bawaan') }}</textarea>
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
                            <option value="XS" {{ old('ukuran_seragam') == 'XS' ? 'selected' : '' }}>XS (Extra Small)</option>
                            <option value="S" {{ old('ukuran_seragam') == 'S' ? 'selected' : '' }}>S (Small)</option>
                            <option value="M" {{ old('ukuran_seragam') == 'M' ? 'selected' : '' }}>M (Medium)</option>
                            <option value="L" {{ old('ukuran_seragam') == 'L' ? 'selected' : '' }}>L (Large)</option>
                            <option value="XL" {{ old('ukuran_seragam') == 'XL' ? 'selected' : '' }}>XL (Extra Large)</option>
                            <option value="XXL" {{ old('ukuran_seragam') == 'XXL' ? 'selected' : '' }}>XXL (Extra Extra Large)</option>
                            <option value="XXXL" {{ old('ukuran_seragam') == 'XXXL' ? 'selected' : '' }}>XXXL (Triple Extra Large)</option>
                        </select>
                        @error('ukuran_seragam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tau MTs/Ponpes Robi'ah dari mana? <span class="required">*</span></label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana1" value="Media Sosial" {{ old('tau_dari_mana') == 'Media Sosial' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="tau_dari_mana1">
                                        Media Sosial
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana2" value="Teman/Keluarga" {{ old('tau_dari_mana') == 'Teman/Keluarga' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tau_dari_mana2">
                                        Teman/Keluarga
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana3" value="Brosur/Spanduk" {{ old('tau_dari_mana') == 'Brosur/Spanduk' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tau_dari_mana3">
                                        Brosur/Spanduk
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tau_dari_mana" id="tau_dari_mana4" value="Lainnya" {{ old('tau_dari_mana') == 'Lainnya' ? 'checked' : '' }}>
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
            </div>

            <!-- Data Orang Tua -->
            <div class="form-section">
                <h4><i class="bi bi-people me-2"></i>Data Orang Tua</h4>
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Ayah</h6>
                    </div>
                    <div class="col-md-4">
                        <label for="nama_ayah" class="form-label">Nama Ayah <span class="required">*</span></label>
                        <input type="text" class="form-control @error('nama_ayah') is-invalid @enderror" 
                               id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah') }}" required>
                        @error('nama_ayah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                        <input type="text" class="form-control @error('pekerjaan_ayah') is-invalid @enderror" 
                               id="pekerjaan_ayah" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}">
                        @error('pekerjaan_ayah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="no_hp_ayah" class="form-label">No. HP Ayah</label>
                        <input type="text" class="form-control @error('no_hp_ayah') is-invalid @enderror" 
                               id="no_hp_ayah" name="no_hp_ayah" value="{{ old('no_hp_ayah') }}">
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
                        <label for="nama_ibu" class="form-label">Nama Ibu <span class="required">*</span></label>
                        <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror" 
                               id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu') }}" required>
                        @error('nama_ibu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                        <input type="text" class="form-control @error('pekerjaan_ibu') is-invalid @enderror" 
                               id="pekerjaan_ibu" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}">
                        @error('pekerjaan_ibu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="no_hp_ibu" class="form-label">No. HP Ibu</label>
                        <input type="text" class="form-control @error('no_hp_ibu') is-invalid @enderror" 
                               id="no_hp_ibu" name="no_hp_ibu" value="{{ old('no_hp_ibu') }}">
                        @error('no_hp_ibu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Data Pendaftaran -->
            <div class="form-section">
                <h4><i class="bi bi-info-circle me-2"></i>Data Pendaftaran</h4>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="jenis_pendaftaran" class="form-label">Jenis Pendaftaran <span class="required">*</span></label>
                        <select class="form-select @error('jenis_pendaftaran') is-invalid @enderror" 
                                id="jenis_pendaftaran" name="jenis_pendaftaran" required onchange="toggleKelasDaftar()">
                            <option value="">Pilih</option>
                            <option value="MTS" {{ old('jenis_pendaftaran') == 'MTS' ? 'selected' : '' }}>MTS</option>
                            <option value="Takhasus" {{ old('jenis_pendaftaran') == 'Takhasus' ? 'selected' : '' }}>Takhasus</option>
                        </select>
                        @error('jenis_pendaftaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                        <input type="text" class="form-control @error('asal_sekolah') is-invalid @enderror" 
                               id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}">
                        @error('asal_sekolah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3" id="kelas_daftar_row">
                    <div class="col-md-6">
                        <label for="kelas_daftar" class="form-label">Kelas yang Didaftarkan <span class="required">*</span></label>
                        <select class="form-select @error('kelas_daftar') is-invalid @enderror" 
                                id="kelas_daftar" name="kelas_daftar">
                            <option value="">Pilih</option>
                            <option value="7" {{ old('kelas_daftar') == '7' ? 'selected' : '' }}>Kelas 7</option>
                            <option value="8" {{ old('kelas_daftar') == '8' ? 'selected' : '' }}>Kelas 8</option>
                            <option value="9" {{ old('kelas_daftar') == '9' ? 'selected' : '' }}>Kelas 9</option>
                        </select>
                        @error('kelas_daftar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            <!-- Upload Bukti Transfer -->
            <div class="form-section">
                <h4><i class="bi bi-receipt me-2"></i>Bukti Transfer Pendaftaran</h4>
                
                <div class="mb-3">
                    <label for="bukti_transfer_pendaftaran" class="form-label">Upload Bukti Transfer <span class="required">*</span></label>
                    <input type="file" class="form-control @error('bukti_transfer_pendaftaran') is-invalid @enderror" 
                           id="bukti_transfer_pendaftaran" name="bukti_transfer_pendaftaran" accept="image/*" onchange="previewImage(this, 'preview-bukti')" required>
                    @error('bukti_transfer_pendaftaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                    <img id="preview-bukti" class="image-preview" style="display: none;" alt="Preview">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-center mb-4">
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-send me-2"></i>Kirim Pendaftaran
                </button>
                <a href="{{ url('/') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/62882008645048?text=Halo,%20saya%20ingin%20bertanya%20tentang%20pendaftaran%20SIRobi'ah" target="_blank" class="whatsapp-btn">
        <i class="bi bi-whatsapp"></i>
        <span>Chat Via Whatsapp</span>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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

            // SweetAlert untuk notifikasi sukses
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Pendaftaran Berhasil!',
                    html: '{{ session('success') }}<br><br><small style="color: #666;">Silakan hubungi admin melalui <a href="https://wa.me/62882008645048?text=Halo,%20saya%20ingin%20bertanya%20tentang%20pendaftaran%20SIRobi\'ah" target="_blank" style="color: #25D366; text-decoration: none; font-weight: bold;"><i class="bi bi-whatsapp"></i> Chat Via WhatsApp</a> untuk informasi lebih lanjut.</small>',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#7A4988',
                    timer: 8000,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Reset form setelah klik OK
                        document.getElementById('formDataPendaftaran').reset();
                        // Scroll ke atas
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            @endif

            // SweetAlert untuk notifikasi error
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Pendaftaran Gagal!',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            @endif

            // SweetAlert untuk validation errors
            @if($errors->any())
                let errorMessage = '<ul style="text-align: left; margin-top: 10px;">';
                @foreach($errors->all() as $error)
                    errorMessage += '<li>{{ $error }}</li>';
                @endforeach
                errorMessage += '</ul>';

                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: errorMessage,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            @endif
        });
    </script>
</body>
</html>
