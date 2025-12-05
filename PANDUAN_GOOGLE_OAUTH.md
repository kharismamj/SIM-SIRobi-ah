# Panduan Mendapatkan Google API untuk Login dengan Google

## 📋 Langkah-langkah

### 1. **Buka Google Cloud Console**

1. Kunjungi: https://console.cloud.google.com/
2. Login dengan akun Google Anda (gunakan akun yang akan digunakan untuk aplikasi)

### 2. **Buat Project Baru (atau Pilih Project yang Ada)**

1. Klik dropdown project di bagian atas (di sebelah "Google Cloud")
2. Klik **"NEW PROJECT"** atau pilih project yang sudah ada
3. Jika membuat baru:
   - Isi **Project name**: `SIRobiah` (atau nama lain)
   - Klik **"CREATE"**
   - Tunggu beberapa detik hingga project dibuat

### 3. **Aktifkan Google+ API / Google Identity API**

1. Di menu kiri, klik **"APIs & Services"** → **"Library"**
2. Cari **"Google+ API"** atau **"Google Identity"**
3. Klik pada **"Google+ API"** atau **"Google Identity API"**
4. Klik tombol **"ENABLE"** untuk mengaktifkan API

**Catatan:** Google+ API sudah deprecated, gunakan **"Google Identity API"** atau **"People API"** jika tersedia.

### 4. **Buat OAuth 2.0 Credentials**

1. Di menu kiri, klik **"APIs & Services"** → **"Credentials"**
2. Klik tombol **"+ CREATE CREDENTIALS"** di bagian atas
3. Pilih **"OAuth client ID"**

### 5. **Konfigurasi OAuth Consent Screen (Jika Belum)**

Jika muncul peringatan untuk mengkonfigurasi OAuth consent screen:

1. Klik **"CONFIGURE CONSENT SCREEN"**
2. Pilih **"External"** (untuk testing) atau **"Internal"** (jika menggunakan Google Workspace)
3. Klik **"CREATE"**
4. Isi form:
   - **App name**: `SIRobiah` (atau nama aplikasi Anda)
   - **User support email**: Pilih email Anda
   - **Developer contact information**: Masukkan email Anda
5. Klik **"SAVE AND CONTINUE"**
6. Di bagian **"Scopes"**, klik **"SAVE AND CONTINUE"** (default sudah cukup)
7. Di bagian **"Test users"** (jika External), klik **"SAVE AND CONTINUE"**
8. Klik **"BACK TO DASHBOARD"**

### 6. **Buat OAuth Client ID**

1. Kembali ke **"Credentials"** → **"+ CREATE CREDENTIALS"** → **"OAuth client ID"**
2. Pilih **Application type**: **"Web application"**
3. Isi **Name**: `SIRobiah Web Client` (atau nama lain)
4. Di bagian **Authorized redirect URIs**, klik **"+ ADD URI"**
5. Masukkan redirect URI sesuai dengan aplikasi Anda:
   
   **⚠️ PENTING: Google OAuth TIDAK menerima domain `.test` atau `localhost` tanpa port!**
   
   **Untuk Laragon/Local Development, gunakan salah satu opsi berikut:**
   
   **Opsi 1: Menggunakan localhost dengan port (RECOMMENDED)**
   ```
   http://localhost:8000/auth/google/callback
   ```
   Atau jika Laragon menggunakan port lain:
   ```
   http://localhost:80/auth/google/callback
   ```
   
   **Opsi 2: Menggunakan 127.0.0.1 dengan port**
   ```
   http://127.0.0.1:8000/auth/google/callback
   ```
   
   **Opsi 3: Menggunakan ngrok untuk membuat public URL (untuk testing)**
   - Install ngrok: https://ngrok.com/
   - Jalankan: `ngrok http 8000`
   - Gunakan URL yang diberikan, contoh:
   ```
   https://abc123.ngrok.io/auth/google/callback
   ```
   
   **Untuk Production:**
   ```
   https://yourdomain.com/auth/google/callback
   ```
6. Klik **"CREATE"**

### 7. **Salin Client ID dan Client Secret**

Setelah OAuth client dibuat, akan muncul popup dengan:
- **Your Client ID**: (contoh: `123456789-abcdefghijklmnop.apps.googleusercontent.com`)
- **Your Client Secret**: (contoh: `GOCSPX-abcdefghijklmnopqrstuvwxyz`)

**PENTING:** Salin kedua nilai ini dan simpan dengan aman!

### 8. **Tambahkan ke File .env**

1. Buka file `.env` di root project
2. Tambahkan atau edit baris berikut:

```env
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnop.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abcdefghijklmnopqrstuvwxyz
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
```

**Untuk Laragon (gunakan localhost dengan port):**
```env
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnop.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abcdefghijklmnopqrstuvwxyz
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

**Atau jika Laragon menggunakan port 80:**
```env
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnop.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abcdefghijklmnopqrstuvwxyz
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
```

**Untuk Production:**
```env
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnop.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abcdefghijklmnopqrstuvwxyz
GOOGLE_REDIRECT_URI=https://yourdomain.com/auth/google/callback
```

### 9. **Verifikasi Konfigurasi**

1. Pastikan file `config/services.php` sudah memiliki konfigurasi Google:
```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URI'),
],
```

2. Clear cache config:
```bash
php artisan config:clear
```

### 10. **Testing**

1. Buka halaman login aplikasi
2. Klik tombol **"Login dengan Google"**
3. Jika berhasil, akan diarahkan ke halaman login Google
4. Setelah login, akan kembali ke aplikasi dan otomatis login

## ⚠️ Catatan Penting

### Redirect URI Harus Cocok

- Redirect URI di Google Cloud Console **HARUS SAMA PERSIS** dengan yang ada di `.env`
- Jika tidak cocok, akan muncul error: `redirect_uri_mismatch`

### Untuk Production

1. Tambahkan redirect URI production di Google Cloud Console
2. Update `.env` dengan credentials yang sama atau buat OAuth client baru untuk production
3. Pastikan domain sudah terverifikasi di Google Search Console (jika diperlukan)

### Keamanan

- **JANGAN** commit file `.env` ke Git
- Simpan Client Secret dengan aman
- Jika Client Secret bocor, segera buat yang baru di Google Cloud Console

## 🔧 Troubleshooting

### Error: "redirect_uri_mismatch"

**Solusi:**
1. Pastikan redirect URI di Google Cloud Console sama dengan di `.env`
2. Pastikan tidak ada spasi atau karakter tambahan
3. Pastikan menggunakan `http://` untuk localhost dan `https://` untuk production
4. **JANGAN gunakan domain `.test`** - gunakan `localhost` dengan port atau `127.0.0.1` dengan port

### Error: "Invalid Redirect: must end with a public top-level domain"

**Solusi:**
- Google OAuth tidak menerima domain `.test`, `.local`, atau `localhost` tanpa port
- Gunakan salah satu opsi berikut:
  1. `http://localhost:8000/auth/google/callback` (dengan port)
  2. `http://127.0.0.1:8000/auth/google/callback` (dengan port)
  3. Gunakan ngrok untuk membuat public URL sementara
  4. Untuk production, gunakan domain dengan TLD seperti `.com`, `.org`, dll

### Error: "Access blocked: This app's request is invalid"

**Solusi:**
1. Pastikan OAuth consent screen sudah dikonfigurasi
2. Jika menggunakan "External", pastikan sudah menambahkan test users
3. Tunggu beberapa menit setelah membuat credentials

### Error: "Invalid client"

**Solusi:**
1. Pastikan Client ID dan Client Secret sudah benar di `.env`
2. Pastikan tidak ada spasi atau karakter tambahan
3. Clear cache: `php artisan config:clear`

## 📝 Checklist

- [ ] Project dibuat di Google Cloud Console
- [ ] Google Identity API diaktifkan
- [ ] OAuth consent screen dikonfigurasi
- [ ] OAuth client ID dibuat (Web application)
- [ ] Redirect URI ditambahkan
- [ ] Client ID dan Client Secret disalin
- [ ] Credentials ditambahkan ke `.env`
- [ ] Config cache di-clear
- [ ] Testing login dengan Google berhasil

## 🎯 Quick Reference

**Google Cloud Console:** https://console.cloud.google.com/
**APIs & Services:** https://console.cloud.google.com/apis
**Credentials:** https://console.cloud.google.com/apis/credentials
**OAuth Consent Screen:** https://console.cloud.google.com/apis/credentials/consent

