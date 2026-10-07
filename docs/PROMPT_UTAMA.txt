# PROMPT UTAMA - Update Project Website Desa RW 7 Temas sesuai Analisis SQA

(Simpan file ini di `docs/PROMPT_UTAMA.txt`. Di chat, kirim pesan pendek per sesi yang menyebut FASE mana yang dikerjakan.)

## PERAN & TUJUAN
Kamu adalah senior PHP engineer sekaligus SQA engineer. Update PENUH project "website-desa-company-profile" (PHP native + MySQL/PDO, XAMPP) agar 100% sesuai analisis di `docs/SQA_EXCEL_EXPORT.txt`. Tidak boleh ada item di analisis itu yang terlewat. Pada tiap sesi, kerjakan HANYA fase yang disebut di pesan chat, lalu berhenti.

## SUMBER KEBENARAN
Baca file `docs/SQA_EXCEL_EXPORT.txt`. File ini berisi SELURUH isi 17 sheet Excel analisis dalam format teks, dipisah per "## SHEET: <nama>". Jangan mencoba membuka file .xlsx. Baca PER BAGIAN sesuai fase (pakai view dengan rentang baris atau grep), jangan membaca seluruh file setiap kali.

Peta file (total 640 baris):
- Baris 8-30: Ringkasan (temuan penting sebelum mulai)
- Baris 31-50: M1_Fitur
- Baris 51-71: M1_Readiness
- Baris 72-112: M1_TestPlan (lingkungan uji, data uji, file uji)
- Baris 113-127: M1_Risk (R-01..R-09)
- Baris 128-156: M2_SRS (REQ-001..023)
- Baris 157-224: M2_TDS (TCON-01..51)
- Baris 225-281: M2_TTM (turunan TDS; abaikan kecuali perlu)
- Baris 282-291: 01_Proyek (aturan field Form UMKM)
- Baris 292-339: 02_BVA (13 kasus)
- Baris 340-381: 03_EP (12 kasus)
- Baris 382-469: 04_Rancangan_dan_Eksekusi (76 test case, kolom "Hasil diharapkan")
- Baris 470-535: 05_Traceability dan 06_Indeks_Incident (rumus/format; TIDAK perlu diimplementasikan)
- Baris 536-582: M4_WhiteBox
- Baris 583-617: M4_UnitTest (UT-01..15)
- Baris 618-640: Temuan_Kode (TK-01..18)

Pemetaan fase ke bagian yang dibaca:
- Fase 1: baris 72-112 dan 618-640 (TK-10, TK-16)
- Fase 2: baris 128-156 dan 382-469 (TC-FN-09..15)
- Fase 3: baris 618-640
- Fase 4: baris 282-381 dan 128-156
- Fase 5: baris 536-617
- Fase 6 dan 7: baris 128-224 dan 382-469

Jika ada konflik antar bagian, jangan menebak: catat di `docs/CATATAN_KONFLIK.md` dan jadikan M2_SRS sebagai acuan.

## ATURAN KERJA
1. Di awal sesi buat task list singkat untuk fase yang diminta saja (bukan semua fase). Commit per fase (conventional commits, sebut ID TK/REQ/TCON di pesan commit).
2. Sebelum mengubah apa pun (sesi pertama): jalankan `git tag baseline-sebelum-perbaikan` lalu buat branch `perbaikan-sqa`. Tag ini wajib dipertahankan karena dipakai untuk mereproduksi defect pada Incident Report.
3. Tetap PHP native + PDO + MySQL. Jangan pindah framework. Satu-satunya dependensi baru: PHPUnit via Composer (require-dev). Struktur folder dan tampilan yang ada jangan diubah kecuali perlu.
4. Jangan menghapus fitur atau halaman yang ada. Pesan untuk pengguna dalam Bahasa Indonesia; teks pesan yang tertulis di analisis dipakai PERSIS.
5. Semua query pakai prepared statement; semua output di-escape dengan htmlspecialchars.
6. Jangan menyatakan selesai sebelum diverifikasi: `php -l` pada semua file PHP yang diubah, import database.sql ke DB kosong (bila relevan dengan fase), jalankan PHPUnit (bila sudah ada), dan smoke test dengan `php -S localhost:8000` + curl/skrip. Jangan memakai browser agent.
7. Di akhir sesi: beri ringkasan maksimal 5 baris (apa yang selesai, apa yang belum, file yang diubah). Jangan lanjut ke fase berikutnya.

## FASE 1 - LINGKUNGAN (TK-10, TK-16, R-08)
- Rekonstruksi skema 6 tabel yang belum ada di dump (konfigurasi, kontak_masuk, pengurus, pencapaian, kegiatan_rutin, keunggulan) dengan membaca query di admin/*.php, kontak.php, tentang.php, index.php, dll. Gabungkan dengan 4 tabel yang sudah ada menjadi `config/database.sql` lengkap (10 tabel + tabel baru dari Fase 2 dan 3), diawali CREATE DATABASE IF NOT EXISTS rw7_temas (utf8mb4), aman diimpor ulang.
- Seed: 1 akun admin uji (username admin, email terisi, hash baru; password ditulis di README), data minimal tiap tabel, konfigurasi default.
- `config/database_fix.sql` saat ini kosong: isi sebagai skrip migrasi (ALTER TABLE) untuk database lama.
- Buat `assets/images/leaders/` dengan .gitkeep; semua kode upload membuat folder tujuan otomatis (mkdir 0755) bila belum ada.
- Tambahkan .htaccess di folder upload yang melarang eksekusi file .php.
- README.md lengkap: prasyarat (PHP >= 8.1), instalasi XAMPP, import DB, akun uji, cara menjalankan test.

## FASE 2 - FITUR BARU: REGISTER & FORGOT PASSWORD (REQ-005, REQ-006, TCON-09..15, R-06, FTR-1/FTR-2)
Register (`admin/register.php`, ditautkan dari halaman login):
- Field: username, nama lengkap, password, konfirmasi password, plus email OPSIONAL. Data uji TC-FN-09 (admin02 / Admin Dua / Admin1234 / konfirmasi sama) harus berhasil TANPA field lain, lalu akun bisa login.
- Aturan: username unik 4-50 karakter (huruf/angka/underscore, setelah trim); nama wajib; password minimal 8 karakter; konfirmasi harus sama; email bila diisi harus valid dan unik. Pesan spesifik: username sudah dipakai, konfirmasi password tidak cocok, password minimal 8 karakter.
- password_hash(PASSWORD_DEFAULT). Username dinormalisasi lowercase (kebijakan untuk TK-06; catat di CHANGELOG).
- Pengaman opsional: konstanta REGISTER_INVITE_CODE di `config/app.php`. Kosong (default) = tanpa kode; bila diisi, form menampilkan field kode dan wajib benar.

Forgot Password (`admin/lupa_password.php` dan `admin/reset_password.php`):
- Tambah kolom admin.email (nullable, UNIQUE) dan tabel password_resets (id, admin_id, token_hash, expires_at, used_at, created_at).
- Input email: SELALU tampilkan pesan netral yang sama, baik email terdaftar maupun tidak (TCON-14). Bila terdaftar: token random_bytes(32), simpan hash SHA-256, berlaku 30 menit, sekali pakai, token lama diinvalidasi.
- Pengiriman lewat Mailer sederhana: MAIL_DRIVER 'log' (default, tulis ke storage/mail.log yang masuk .gitignore, supaya bisa diuji tanpa SMTP) atau 'mail' (fungsi mail()).
- reset_password.php?token=...: token tidak valid/kedaluwarsa/sudah dipakai -> pesan tautan tidak valid atau kedaluwarsa + tautan ke ajukan reset baru (TCON-15). Password baru minimal 8 karakter + konfirmasi; setelah sukses token ditandai terpakai, redirect ke login dengan pesan sukses.
- Tambah tautan "Daftar" dan "Lupa password?" di halaman login.

## FASE 3 - PERBAIKI SEMUA TEMUAN_KODE (kerjakan satu per satu)
- TK-01 buat_admin.php: hapus dari web root; ganti dengan scripts/buat_admin_cli.php yang hanya jalan via CLI (php_sapi_name()==='cli'), tanpa kredensial hard-coded (ambil dari argumen/prompt).
- TK-02 umkm_form.php: simpan hanya jika $error kosong; pesan error upload tampil.
- TK-03 berita_form.php: tangkap PDOException (kode 23000) dan TOLAK dengan pesan terkendali bahwa judul sudah dipakai (sesuai TC-FN-20), tanpa error fatal.
- TK-04 semua form: trim() dan pembanding === '' (nilai '0' valid, spasi saja ditolak).
- TK-05 berita_hapus.php: validasi id integer, hapus file gambar terkait (path aman), POST + CSRF, id tidak valid -> redirect dengan pesan tanpa error.
- TK-06 kebijakan username case-insensitive + normalisasi lowercase, didokumentasikan.
- TK-07 pengaturan.php upload: whitelist ekstensi (sesuai REQ-023), validasi finfo/getimagesize (bukan $_FILES['type']), batas ukuran, cek UPLOAD_ERR_OK, nama file di-random. Samakan batas 2 MB dengan nilai yang dipakai TCON-51/sheet 04.
- TK-08 pengaturan.php: whitelist nama_setting yang boleh di-update; kunci POST lain diabaikan.
- TK-09 umkm_form.php: validasi server-side nama 1-100, kontak maksimal 20, email valid, kategori dalam enum; INSERT/UPDATE dibungkus try/catch.
- TK-11 generate_slug(): trim '-' di tepi, transliterasi karakter beraksen.
- TK-12 format_date(): ganti strftime dengan DateTime + peta nama bulan Indonesia (tidak bergantung locale).
- TK-13 Database::connect(): lempar exception (bukan echo); semua pemanggil menangkap Throwable dan menampilkan pesan terkendali tanpa membocorkan detail.
- TK-14 semua aksi hapus dan ubah status (kontak_masuk, *_hapus.php): POST + token CSRF + konfirmasi. Buat config/security.php (csrf_token, csrf_field, csrf_verify); ganti semua tautan GET menjadi form POST.
- TK-15 semua *_form.php mode edit: id tidak ditemukan -> redirect + pesan, tanpa warning.
- TK-17 satukan nama tabel ke kontak_masuk (process/contact.php, kontak.php, halaman admin); cek kolom dan pastikan pesan dari semua jalur muncul di Pesan Masuk.
- TK-18 login: rate limit lewat tabel login_attempts (default 5 gagal per 15 menit per username+IP, nilai di config/app.php, reset saat sukses) dan session_regenerate_id(true) setelah login berhasil. Pesan kredensial salah tetap generik sesuai REQ-002.
- Tambahan: periksa halaman publik (berita, UMKM) agar semua output di-escape (R-09); pastikan tidak ada kredensial default di kode (R-01).

## FASE 4 - VALIDASI SESUAI BVA & EP (02_BVA, 03_EP, REQ-009, REQ-013, REQ-016, REQ-017)
- Form UMKM harus MENERIMA: nama 1..100 karakter, kontak 1..20, gambar 100..1.999.999 byte (jpg/jpeg/png) sesuai 13 TC-BVA; dan MENOLAK sesuai 12 TC-EP dengan pesan persis dari analisis: 'Nama Usaha dan Kategori wajib diisi.', batas 100 karakter, batas 20 karakter, format email, kategori tidak valid, tipe file tidak diizinkan, ukuran terlalu besar. Pakai mb_strlen; gambar ditolak jika >= 2.000.000 byte.
- Aturan gambar yang sama untuk berita, UMKM, pengurus. Numerik: urutan pengurus, tahun dan urutan pencapaian harus bilangan bulat tidak negatif (TCON-40, TCON-42).
- Validasi di server; atribut HTML (required, maxlength) hanya pelengkap.

## FASE 5 - TESTABILITY & UNIT TEST (M4_UnitTest, M4_WhiteBox)
- Refactor login: `src/Auth/AuthService.php` (attempt(username, password)), AdminRepositoryInterface (findByUsername) + implementasi PDO, abstraksi session (implementasi nyata dan ArraySession untuk tes). admin/index.php menjadi tipis; perilaku tetap sama.
- composer.json (phpunit di require-dev), phpunit.xml, folder tests/. Implementasikan UT-01..UT-15 PERSIS seperti sheet (Arrange-Act-Assert) dengan Stub, Mock, Fake (dan Dummy).
- Penyesuaian akibat perbaikan: UT-04 sekarang mengharapkan 'hello-world' (TK-11 sudah diperbaiki) dan UT-11 mengharapkan '24 Agustus 2025'. Tulis alasannya di komentar test.
- Tambah test: validator UMKM (13 kasus BVA + 12 kasus EP via data provider), validator Register, dan token reset (valid, kedaluwarsa, sudah dipakai).
- Tulis cara menjalankan coverage (Xdebug/PCOV) di README; folder coverage/ masuk .gitignore.
- Buat `docs/whitebox-login.md`: analisis ulang statement coverage, branch coverage, dan V(G) untuk login SETELAH refactor (struktur kode sudah berubah dari sheet M4_WhiteBox).

## FASE 6 - SINKRONISASI DOKUMEN
- Perbarui `diagram_usecase.html`: tambahkan use case Register dan Forgot Password.
- Buat `docs/CHANGELOG-SQA.md` berisi tabel: TK-01..18 (status, file, commit), REQ-001..023 (file implementasi), TCON-01..51 (cara verifikasi singkat), UT-01..15 (nama test), R-01..09 (mitigasi). Tambah bagian "Tidak dikerjakan / butuh keputusan manusia" beserta alasannya.
- JANGAN mengedit file Excel; kolom kuning (hasil aktual, status, evidence) diisi manual oleh pemilik.

## FASE 7 - AUDIT MENYELURUH & FIXTURE UJI
7.1 Login (TCON-04, TCON-05, TCON-07)
- admin/index.php: gunakan `$_POST['username'] ?? ''` dan `$_POST['password'] ?? ''`. Jika salah satu kosong setelah trim, tolak dengan pesan error tanpa membuat sesi dan tanpa notice PHP (bypass atribut required harus tetap aman).
- Pastikan input berisi kutip/SQL tidak memengaruhi query (prepared statement) dan halaman login saat sudah login tetap redirect ke dashboard.php.

7.2 Ekstrak pesan persis dari analisis
- Dari bagian sheet 04 (kolom "Hasil diharapkan") dan M2_SRS, kumpulkan SEMUA teks pesan yang ditulis dalam tanda kutip tunggal (contoh: 'Judul dan Konten wajib diisi.', 'Nama Usaha dan Kategori wajib diisi.', 'Selamat Datang, <nama lengkap>!', pesan login salah). Simpan di `docs/DAFTAR_PESAN.md` beserta file kode tempat pesan itu dipakai. Pesan yang tidak tertulis persis di analisis (mis. batas 100 karakter, format email) dibuat konsisten dan tercatat di file yang sama.

7.3 Audit semua requirement berstatus "Ada"
- Untuk setiap REQ berstatus "Ada" di M2_SRS (REQ-001..004, 007..012, 014..023), baca kode terkait dan verifikasi perilakunya benar-benar sesuai pernyataan requirement. Contoh wajib dicek: hanya berita published tampil di berita.php/index.php; hanya UMKM aktif tampil di publik; daftar pesan masuk urut terbaru; status fasilitas tiga nilai; dashboard menampilkan total berita/UMKM/fasilitas dan pesan belum dibaca yang benar, dan badge berkurang setelah pesan ditandai dibaca (TCON-46); perubahan pengaturan tampil di halaman Kontak publik (TCON-48).
- Jika ada ketidaksesuaian, perbaiki dan catat sebagai temuan tambahan "TK-19, TK-20, ..." di docs/CHANGELOG-SQA.md (jangan mengubah nomor TK yang sudah ada).

7.4 Hapus file gambar yang tidak terpakai
- Saat edit dengan penggantian gambar dan saat hapus data pada berita (TCON-24, TCON-25), UMKM (TCON-33), fasilitas (TCON-37), pengurus (TCON-41): hapus file lama dari disk. Pastikan path aman (basename, hanya di dalam folder upload yang benar) dan jangan menghapus gambar bawaan/seed yang dipakai record lain.

7.5 Fixture file uji upload
- Buat `scripts/buat_fixture_upload.php` (CLI) yang menghasilkan folder tests/fixtures/ berisi: PNG valid berukuran persis 100, 101, 1.000.000, 1.999.998, 1.999.999 byte (PNG valid + padding yang tetap terbaca sebagai gambar); JPG 500 KB; JPG 2.500.000 byte; file .gif; file .pdf; shell.php (berisi kode tidak berbahaya, hanya echo teks) untuk uji TCON-50/TK-07. Skrip memverifikasi ukuran byte akhir. Fixture dimasukkan ke .gitignore kecuali skripnya.

7.6 (OPSIONAL, kerjakan hanya jika diminta) Verifikasi per test case
- Buat skrip smoke test otomatis (PHP CLI + curl, atau bash) yang menjalankan 76 TC di sheet 04 yang bisa diotomasi lewat HTTP terhadap `php -S localhost:8000` dengan DB uji. Hasil ditulis ke `docs/HASIL_VERIFIKASI_LOKAL.md` (TC-ID, hasil diharapkan, hasil aktual, LULUS/GAGAL). Tandai TC yang tidak bisa diotomasi ("perlu uji manual di browser") beserta alasannya. Tulis jelas bahwa ini verifikasi developer, bukan pengganti eksekusi resmi pemilik di kolom kuning Excel.
- Semua TC berstatus GAGAL harus diperbaiki, atau dijelaskan di bagian "butuh keputusan manusia".

7.7 (OPSIONAL, paling akhir) Cypress E2E: login valid/invalid dan CRUD berita di cypress/e2e dengan atribut data-testid pada form login dan berita.

## DEFINISI SELESAI (untuk sesi terakhir)
(a) hasil php -l semua file, (b) output PHPUnit, (c) hasil smoke test untuk setiap TCON berprioritas High, (d) tabel di CHANGELOG-SQA.md tanpa baris kosong, (e) daftar commit per fase.

## LARANGAN
Jangan mengarang requirement di luar analisis. Jangan mengubah teks pesan yang sudah ditentukan analisis. Jangan menyimpan password atau token dalam bentuk plaintext. Jangan commit folder vendor/, coverage/, storage/mail.log. Jangan lanjut ke fase lain di luar yang diminta pada sesi ini.
