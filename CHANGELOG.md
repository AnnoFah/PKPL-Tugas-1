# CHANGELOG - Website Desa RW 7 Temas

## [Fase 2] - 2026-10-07
### Ditambahkan
- **Fitur Registrasi Admin (`admin/register.php`)**:
  - Pendaftaran akun admin baru dengan field: `username`, `nama_lengkap`, `password`, `konfirmasi_password`, dan `email` (opsional).
  - Kebijakan autentikasi & sanitasi: username dinormalisasi ke *lowercase* (`strtolower`) untuk mitigasi inkonsistensi perbandingan `ci` (TK-06, REQ-005, TC-FN-09..12).
  - Validasi ketat: username unik (4–50 karakter, alphanumeric + underscore), password minimal 8 karakter, konfirmasi password wajib cocok.
  - Pengaman tambahan: konfigurasi `REGISTER_INVITE_CODE` di `config/app.php` (default kosong).
- **Fitur Lupa Password (`admin/lupa_password.php`) & Reset Password (`admin/reset_password.php`)**:
  - Kolom `email` pada tabel `admin` dan tabel pelacak `password_resets` (REQ-006, TCON-13..15, TC-FN-13..15).
  - Pesan netral selalu ditampilkan untuk input email (terdaftar maupun tidak terdaftar) demi privasi akun.
  - Token kriptografi aman (`random_bytes(32)` + SHA-256), masa berlaku 30 menit, sekali pakai, dan otomatis membatalkan token lama.
  - Driver mailer fleksibel: `MAIL_DRIVER` ('log' ke `storage/mail.log` atau 'mail' via fungsi PHP `mail()`).
- **Tautan Navigasi Login (`admin/index.php`)**:
  - Menambahkan tautan "Daftar" dan "Lupa password?" di bawah form login.
  - Penanganan notifikasi sukses setelah pendaftaran (`?registered=1`) dan setelah reset password (`?reset=1`).
