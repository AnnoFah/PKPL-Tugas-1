# DAFTAR_PESAN: Katalog Pesan Aplikasi Terstandarisasi

Dokumen ini memuat seluruh teks pesan antarmuka, peringatan, dan notifikasi kesalahan yang diekstraksi secara presisi dari **Sheet 04 (Rancangan dan Eksekusi)** dan **Sheet M2_SRS**, beserta file kode tempat pesan tersebut diimplementasikan.

---

## 1. Modul Autentikasi (FS-01: Login, Register, Lupa Sandi)

| No | Teks Pesan Persis | Konteks Munculnya Pesan | File Implementasi | Test Case Terkait |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `'Username atau password yang Anda masukkan salah.'` | Kredensial tidak valid (password salah, username tidak ada, input kosong setelah trim) | `admin/index.php` | TC-FN-02, TC-FN-03, TC-FN-04, TC-FN-05 |
| 2 | `'Terlalu banyak percobaan login gagal. Silakan coba lagi nanti.'` | Percobaan login gagal $\ge 5$ kali dalam rentang 15 menit (Rate Limiting) | `admin/index.php`, `src/Auth/AuthService.php` | TK-18, TC-FN-04 |
| 3 | `'Terjadi kesalahan pada sistem.'` | Exception basis data atau Throwable tak terduga saat login | `admin/index.php` | TK-13, WB-06 |
| 4 | `'Akun berhasil dibuat. Silakan login.'` | Pendaftaran admin baru berhasil disimpan ke basis data | `admin/index.php`, `admin/register.php` | TC-FN-09 |
| 5 | `'Username sudah dipakai.'` | Pendaftaran admin dengan username yang telah terdaftar | `admin/register.php` | TC-FN-10 |
| 6 | `'Password minimal 8 karakter.'` | Kata sandi pendaftaran kurang dari 8 karakter | `admin/register.php`, `config/validation.php` | TC-FN-12 |
| 7 | `'Konfirmasi password tidak cocok.'` | Konfirmasi sandi berbeda dengan sandi yang dimasukkan | `admin/register.php`, `config/validation.php` | TC-FN-11 |
| 8 | `'Jika email terdaftar, instruksi reset password telah dikirimkan.'` | Pesan netral respons form lupa password (ada maupun tidak ada email) | `admin/lupa_password.php` | TC-FN-13, TC-FN-14 |
| 9 | `'Tautan reset password tidak valid atau telah kedaluwarsa.'` | Token reset password tidak ditemukan, basi (>30 menit), atau sudah terpakai | `admin/reset_password.php` | TC-FN-15 |
| 10 | `'Password berhasil direset. Silakan login dengan password baru.'` | Pengubahan kata sandi baru berhasil dilakukan | `admin/index.php`, `admin/reset_password.php` | TC-FN-15 |

---

## 2. Modul Dashboard (FS-02)

| No | Teks Pesan Persis | Konteks Munculnya Pesan | File Implementasi | Test Case Terkait |
| :--- | :--- | :--- | :--- | :--- |
| 11 | `'Selamat Datang, ' . htmlspecialchars($_SESSION['admin_nama']) . '!'` | Sambutan nama lengkap admin yang sedang aktif di dashboard | `admin/dashboard.php` | TC-FN-16 |

---

## 3. Modul Manajemen Berita (FS-03)

| No | Teks Pesan Persis | Konteks Munculnya Pesan | File Implementasi | Test Case Terkait |
| :--- | :--- | :--- | :--- | :--- |
| 12 | `'Judul dan Konten wajib diisi.'` | Formulir berita disubmit dengan judul atau konten kosong | `admin/berita_form.php` | TC-FN-18, TC-FN-19 |
| 13 | `'Judul berita sudah digunakan, silakan gunakan judul lain.'` | Penambahan berita dengan judul yang menghasilkan slug duplikat | `admin/berita_form.php` | TK-03, TC-FN-20 |
| 14 | `'Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.'` | Unggahan gambar berita memiliki ekstensi selain JPG, JPEG, PNG atau MIME palsu | `admin/berita_form.php` | TC-FN-22 |
| 15 | `'Ukuran file terlalu besar. Maksimal 2MB.'` | Unggahan gambar berita berukuran $\ge 2.000.000$ byte | `admin/berita_form.php` | TC-FN-23 |

---

## 4. Modul Manajemen UMKM (FS-04)

| No | Teks Pesan Persis | Konteks Munculnya Pesan | File Implementasi | Test Case Terkait |
| :--- | :--- | :--- | :--- | :--- |
| 16 | `'Nama Usaha dan Kategori wajib diisi.'` | Nama usaha atau kategori UMKM kosong | `admin/umkm_form.php`, `config/validation.php` | TC-FN-28, TC-EP-06 |
| 17 | `'Nama Usaha maksimal 100 karakter.'` | Nama usaha melebihi panjang 100 karakter | `admin/umkm_form.php`, `config/validation.php` | TC-FN-29, TC-EP-07 |
| 18 | `'Kontak maksimal 20 karakter.'` | Nomor kontak/telepon UMKM melebihi panjang 20 karakter | `admin/umkm_form.php`, `config/validation.php` | TC-FN-30, TC-EP-08 |
| 19 | `'Format email tidak valid.'` | Format email UMKM tidak valid sesuai standar `FILTER_VALIDATE_EMAIL` | `admin/umkm_form.php`, `config/validation.php` | TC-FN-31, TC-EP-09 |
| 20 | `'Kategori tidak valid.'` | Kategori UMKM di luar enum sah (kuliner, kerajinan, hiburan, jasa, toko) | `admin/umkm_form.php`, `config/validation.php` | TC-EP-10 |
| 21 | `'Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.'` | Unggahan gambar UMKM berformat bukan JPG/JPEG/PNG (misal GIF) | `admin/umkm_form.php`, `config/validation.php` | TC-FN-32, TC-EP-11 |
| 22 | `'Ukuran file terlalu besar. Maksimal 2MB.'` | Unggahan gambar UMKM berukuran $\ge 2.000.000$ byte (misal 2.500.000 byte) | `admin/umkm_form.php`, `config/validation.php` | TC-FN-32, TC-EP-12 |

---

## 5. Modul Fasilitas & Profil Desa (FS-05 & FS-06)

| No | Teks Pesan Persis | Konteks Munculnya Pesan | File Implementasi | Test Case Terkait |
| :--- | :--- | :--- | :--- | :--- |
| 23 | `'Nama Fasilitas dan Kategori wajib diisi.'` | Nama fasilitas atau kategori fasilitas kosong saat disubmit | `admin/fasilitas_form.php` | TC-FN-35 |
| 24 | `'Nama dan Jabatan wajib diisi.'` | Nama atau jabatan pengurus kosong saat disubmit | `admin/pengurus_form.php` | TC-FN-39 |
| 25 | `'Urutan tampilan harus berupa bilangan bulat tidak negatif.'` | Urutan pengurus/pencapaian/kegiatan diisi huruf ('abc') atau nilai negatif (-5) | `admin/pengurus_form.php`, `config/validation.php` | TC-FN-40 |
| 26 | `'Judul Pencapaian wajib diisi.'` | Judul pencapaian kosong saat form disubmit | `admin/pencapaian_form.php` | TC-FN-42 |
| 27 | `'Tahun harus berupa bilangan bulat tidak negatif.'` | Tahun pencapaian bernilai negatif atau non-angka | `admin/pencapaian_form.php` | TCON-42 |
| 28 | `'Nama Kegiatan wajib diisi.'` | Nama kegiatan rutin kosong saat disubmit | `admin/kegiatan_rutin_form.php` | TC-FN-43 |
| 29 | `'Judul dan Deskripsi wajib diisi.'` | Judul atau deskripsi keunggulan kosong saat disubmit | `admin/keunggulan_form.php` | TC-FN-44 |

---

## 6. Modul Pengaturan Website & Kontak Publik (FS-07 & FS-08)

| No | Teks Pesan Persis | Konteks Munculnya Pesan | File Implementasi | Test Case Terkait |
| :--- | :--- | :--- | :--- | :--- |
| 30 | `'Pengaturan berhasil disimpan.'` | Perubahan pengaturan teks website berhasil disimpan | `admin/pengaturan.php` | TC-FN-48 |
| 31 | `'Tipe file untuk ' . $setting_name . ' tidak diizinkan. Harap upload JPG, JPEG, PNG, atau GIF.'` | Berkas gambar sejarah/tradisi berformat di luar whitelist (misal `.php`) | `admin/pengaturan.php` | TC-FN-50 |
| 32 | `'Ukuran file untuk ' . $setting_name . ' terlalu besar. Maksimal 2MB.'` | Berkas gambar sejarah/tradisi berukuran $\ge 2.000.000$ byte | `admin/pengaturan.php` | TC-FN-51 |
| 33 | `'Nama, Email, dan Pesan wajib diisi.'` | Form kontak publik disubmit dengan field wajib kosong | `kontak.php` | TC-FN-45 |
| 34 | `'Terima kasih! Pesan Anda telah berhasil dikirim.'` | Pesan kontak publik via form biasa berhasil tersimpan ke basis data | `kontak.php` | TC-FN-45 |
| 35 | `'Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.'` | Pesan kontak publik via AJAX berhasil tersimpan ke basis data | `process/contact.php` | TK-17, TC-FN-45 |
