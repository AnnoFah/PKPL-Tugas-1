# EXPORT TEKS: Paket_SQA_Website_Desa_RW7_Admin.xlsx

File ini adalah salinan teks dari seluruh sheet Excel (nilai sel dipisah ` | `, baris kosong dibuang, sel kosong di ujung baris dibuang).
Sel yang sengaja kosong di tengah baris ditulis sebagai ` |  | `. Kolom kuning (Hasil Aktual, Status, Tanggal, Tester, Evidence, Incident ID) memang kosong karena diisi saat eksekusi.
Sheet 05_Traceability berisi rumus otomatis dari sheet 04 sehingga tidak perlu diimplementasikan di kode.


## SHEET: Ringkasan

Paket Artefak SQA - Website Company Profile RW 07 Temas (Role: Admin)
Modul 1-4 (PKPL/SQA UMM). Disusun dari code review project website-desa-company-profile. Sel kuning = diisi saat eksekusi.
Temuan penting sebelum mulai
1. Register & Forgot Password belum ada | Di kode hanya ada Login & Logout; admin dibuat lewat buat_admin.php. Syarat Modul 1 (3 fitur autentikasi + 5 fitur tambahan) belum terpenuhi untuk 2 fitur. Kondisi uji untuk keduanya (TCON-09 s.d. TCON-15) sudah disiapkan sebagai 'Planned'. Sampaikan ke asprak (status 'Approved with Notes') dan implementasikan sebelum Modul 3.
2. Fitur tambahan sudah melimpah | Dashboard, Berita, UMKM, Fasilitas, Pengurus, Pencapaian, Kegiatan Rutin, Keunggulan, Pesan Masuk, Pengaturan = 10 fitur (butuh minimal 5).
3. Kandidat defect dari code review | 18 temuan di sheet Temuan_Kode (mis. upload di pengaturan hanya cek MIME klien, error upload UMKM diabaikan, buat_admin.php publik). Semua berstatus hipotesis sampai dikonfirmasi saat eksekusi.
4. Lingkungan uji | database.sql hanya memuat 4 dari 10 tabel; folder assets/images/leaders/ tidak ada di zip. Lengkapi sebelum Modul 3.
5. Modul 5 dan 6 | Modul 5-6 belum Anda unggah, jadi hanya tercantum sebagai rencana di Test Plan (Cypress untuk web E2E; non-fungsional).
Peta modul, sheet, dan bobot penilaian
Modul | Sheet artefak | Keluaran | Bobot rubrik
Modul 1 Test Plan | M1_Fitur, M1_Readiness, M1_TestPlan, M1_Risk | Test Plan ISO 29119-3, Risk Register (9 risiko), checklist 13 item | Test Plan 40% | Risiko 25% | Kesiapan 15% | Demo 20%
Modul 2 Test Design | M2_SRS, M2_TDS, M2_TTM | SRS awal (23 REQ), TDS (8 feature set, 51 kondisi), TTM | TDS 35% | TTM 30% | Dokumentasi 15% | Demo 20%
Modul 3 Black-box | 01_Proyek, 02_BVA, 03_EP, 04_Rancangan_dan_Eksekusi, 05_Traceability, 06_Indeks_Incident | BVA 4n+1 (13 kasus), EP Weak Robust (12 kasus), 76 test case, traceability otomatis | BVA+EP 30% | Desain TC 25% | Eksekusi 25% | Incident+TTM 15% | Penjelasan 5%
Modul 4 White-box | M4_WhiteBox, M4_UnitTest | Statement/Branch coverage login, rencana unit test + test double + langkah Git/GitHub | Manual 15% | Unit test 30% | Test double 25% | GitHub Issues 20% | Dokumen 10%
Pendukung | Temuan_Kode | Kandidat defect + saran perbaikan | -
Cara pakai
Isi dan eksekusi | Di sheet 04, isi kolom kuning (Hasil Aktual, Status, Tanggal, Tester, Evidence, Incident ID). Status hanya: Lulus / Gagal / Terblokir.
Traceability otomatis | Sheet 05 menghitung jumlah TC dan status tiap kondisi dari sheet 04 lewat rumus; tidak perlu diubah manual.
Template resmi | Salin isi sheet ke template laboratorium (Test Plan, TDS, TTM, workbook Modul 3, White Box Template) agar format sesuai penilaian. Nama sheet 01_-06_ mengikuti workbook Modul 3.
Placeholder | Teks dalam [kurung siku] pada M1_TestPlan harus Anda isi (spesifikasi laptop, versi PHP, dst.).

## SHEET: M1_Fitur

Modul 1 - Inventaris Fitur (Role: Admin)
Syarat: 3 fitur autentikasi + minimal 5 fitur tambahan.
ID | Fitur | File | Kategori | Variasi pengujian | Status
F01 | Login | admin/index.php | Autentikasi | Validasi kredensial, multi-kondisi (user ada, password cocok, sesi) | Ada
F02 | Register | (belum ada) | Autentikasi | Validasi teks, keunikan username, aturan password | BELUM ADA
F03 | Forgot Password | (belum ada) | Autentikasi | Token berbatas waktu, logika multi-kondisi | BELUM ADA
F04 | Logout | admin/logout.php | Pendukung | Perubahan state sesi | Ada
F05 | Kelola Berita | admin/berita*.php | Tambahan 1 | CRUD, teks, upload (ukuran/ekstensi), status draft/published | Ada
F06 | Kelola UMKM | admin/umkm*.php | Tambahan 2 | Teks + enum kategori, batas panjang, email, upload, status aktif/nonaktif | Ada
F07 | Kelola Fasilitas | admin/fasilitas*.php | Tambahan 3 | CRUD, status 3 nilai (state-based) | Ada
F08 | Pesan Masuk | admin/kontak_masuk.php | Tambahan 4 | Workflow belum dibaca ke sudah dibaca, hapus | Ada
F09 | Pengaturan Website | admin/pengaturan.php | Tambahan 5 | Update konfigurasi, upload gambar, transaksi DB | Ada
F10 | Dashboard | admin/dashboard.php | Ekstra | Agregasi data | Ada
F11 | Kelola Pengurus | admin/pengurus*.php | Ekstra | Numerik (urutan), upload foto | Ada
F12 | Kelola Pencapaian | admin/pencapaian*.php | Ekstra | Numerik (tahun, urutan) | Ada
F13 | Kelola Kegiatan Rutin | admin/kegiatan_rutin*.php | Ekstra | CRUD sederhana | Ada
F14 | Kelola Keunggulan | admin/keunggulan*.php | Ekstra | CRUD, 2 field wajib | Ada

## SHEET: M1_Readiness

Modul 1 - Project Readiness Checklist (13 item)
Salin nilai TRUE/FALSE ke Project Registration Spreadsheet pada baris proyek Anda.
Kode | Persyaratan | Status | Catatan
PRJ-1 | Dikembangkan atau dipahami sepenuhnya oleh mahasiswa | True | Sesuai pernyataan Anda; siap dijelaskan saat demo.
PRJ-2 | Dapat dijalankan lokal / online / didemokan | True | PHP + MySQL (XAMPP); lengkapi dump database.
PRJ-3 | Ada interaksi, pemrosesan, dan keluaran nyata | True | CRUD, upload, login, pesan masuk.
ROL-1 | Satu role dipakai konsisten | True | Role: Admin.
FTR-1 | Minimal 8 fitur: 3 autentikasi + 5 tambahan | False | Tambahan sudah 10; autentikasi baru Login (Register & Forgot Password belum ada).
FTR-2 | Mencakup Login, Register, Forgot Password | False | Register & Forgot Password harus diimplementasikan.
FTR-3 | 5 fitur tambahan punya fungsi dan skenario uji jelas | True | Lihat M1_Fitur dan M2_TDS.
UNQ-1 | Produk sama hanya untuk platform berbeda | True | Konfirmasi ke asprak bahwa belum ada mahasiswa lain memakai web ini.
RDY-3 | Variasi input numerik/teks dan validasi untuk EP & BVA | True | Panjang nama/kontak, ukuran gambar, urutan, tahun.
RDY-4 | Dapat menunjukkan source code untuk white-box | True | Repo Git tersedia; fokus admin/index.php dan config/database.php.
RDY-5 | Mendukung automated testing alur jelas | True | Cypress: login valid/invalid dan CRUD berita.
RDY-6 | Ada CRUD, perubahan status, workflow, atau business rule | True | Status berita/UMKM/fasilitas; status baca pesan.
REQ-1 | Sumber requirement awal teridentifikasi | True | diagram_usecase.html dan sheet M2_SRS.
Progress |  | 11/13
Rekomendasi status awal asprak: Approved with Notes (tutup gap FTR-1/FTR-2 sebelum demo Lab Session).

## SHEET: M1_TestPlan

Modul 1 - Test Plan (ISO/IEC/IEEE 29119-3, versi praktikum)
Isi [dalam kurung siku] dengan data Anda.
1. Context of Testing
Test item | Website Company Profile RW 07 Temas, bagian Panel Admin (PHP native, MySQL via PDO).
Platform | Web (desktop browser).
Role under test | Admin (satu role, konsisten sampai UAP).
In scope | Login, Logout, Dashboard, Kelola Berita, UMKM, Fasilitas, Pengurus, Pencapaian, Kegiatan Rutin, Keunggulan, Pesan Masuk, Pengaturan; Register dan Forgot Password setelah diimplementasikan.
Out of scope | Fungsi role pengunjung; tampilan publik selain sebagai verifikasi hasil aksi admin; hosting/server; pengiriman email nyata; pengujian beban skala besar.
Assumptions | SRS disusun bertahap (M2_SRS); database rw7_temas lengkap dan ter-seed; akun admin uji tersedia.
Constraints | Kode procedural dan coupling tinggi; dump SQL belum lengkap; Register/Forgot Password belum ada; tenggat per modul.
2. Test Strategy
Test level | System testing; unit/integration testing pada Modul 4.
Primary test type | Functional; non-functional dasar pada Modul 6 (keamanan, usabilitas, kompatibilitas browser).
Pendekatan | Risk-based: prioritas High pada autentikasi, upload (berita, UMKM, pengaturan), hapus data.
Teknik per modul | M2: feature set, test condition, coverage item, TTM. M3: BVA 4n+1 dan EP Weak Robust pada Form UMKM (Decision Table sebagai teori). M4: statement + branch coverage login, unit test helper, test double. M5: Cypress E2E (login valid/invalid, CRUD berita). M6: keamanan (SQLi, XSS, upload, CSRF, brute force), kompatibilitas, performa ringan.
Entry criteria | Aplikasi berjalan lokal; DB lengkap; akun uji; SRS v1; Test Plan disetujui asprak.
Exit criteria | 100% kondisi High punya TC dan dieksekusi; minimal 90% Medium dieksekusi; tidak ada defect Tinggi terbuka tanpa rencana; semua incident beserta evidence; TTM terbarui.
Pass/fail criteria | Lulus jika hasil aktual sama dengan diharapkan; Gagal jika berbeda; Terblokir jika prasyarat/lingkungan tidak tersedia.
Retesting & regression | Retest TC yang gagal setelah perbaikan; regresi TC High pada feature set yang sama (kelak diotomasi di Modul 5).
3. Test Environment
Perangkat | [isi spesifikasi laptop: CPU, RAM] / [OS dan versi]
Server | XAMPP: Apache, PHP [isi versi], MySQL/MariaDB [isi versi]; database rw7_temas.
Browser | Chrome versi terbaru (utama), Firefox (pembanding).
Jaringan | Localhost; simulasi lambat via DevTools pada Modul 6.
Akun & data uji | Akun admin uji; file uji: JPG/PNG 100 B, 500 KB, 1.999.999 B; JPG 2.500.000 B; file .gif, .pdf, shell.php.
Tools | Excel (workbook artefak), GitHub (branch testing + Issues), PHPUnit, Cypress, Chrome DevTools, alat tangkap layar.
4. Test Schedule
Modul 1 | SQA Fundamentals dan Test Management: Test Plan, Risk Register, registrasi proyek.
Modul 2 | Test Design dan Traceability: SRS, TDS, TTM.
Modul 3 | Black-box: BVA, EP, eksekusi manual, incident report.
Modul 4 | White-box dan unit testing: coverage, test double, GitHub.
Modul 5 | Automated testing (Cypress): login dan CRUD berita.
Modul 6 | Non-functional testing.
Final Assessment | [isi tanggal dari jadwal laboratorium] - Test Completion Report.
5. Test Deliverables
Modul 1 | Test Plan; entri Project Registration Spreadsheet.
Modul 2-4 | SRS, TDS, TTM, test case + execution log, incident report, laporan white-box, commit Unit Testing, GitHub Issue.
Akhir | Test Completion Report.

## SHEET: M1_Risk

Modul 1 - Risk Register
Priority = Impact x Likelihood (skala 1-5). Level: >=15 High, 8-14 Medium, <8 Low.
ID | Deskripsi risiko | Tipe | Impact | Likelihood | Priority | Level | Mitigasi | Terkait
R-01 | Akses admin tak sah karena buat_admin.php publik dan kredensial default di kode | Product | 5 | 4 | 20 | High | Uji akses tanpa login (C06); hapus/lindungi skrip; wajibkan ganti password awal. | TK-01
R-02 | Brute force login tanpa pembatasan percobaan | Product | 4 | 4 | 16 | High | Uji 20 percobaan gagal (C04); rekomendasi rate limit + session_regenerate_id. | TK-18
R-03 | Upload file berbahaya/tidak valid (validasi MIME klien, error upload diabaikan) | Product | 5 | 3 | 15 | High | Prioritas High pada C22, C23, C32, C50; uji ekstensi ganda dan MIME palsu. | TK-02, TK-07
R-04 | Kehilangan data akibat hapus via GET tanpa konfirmasi/CSRF; file yatim | Product | 4 | 3 | 12 | Medium | Uji hapus (C25, C37, C47); verifikasi file ikut terhapus; usulkan POST + token. | TK-05, TK-14
R-05 | Exception database tak tertangkap (slug duplikat, batas panjang, enum) menghasilkan error fatal | Product | 3 | 4 | 12 | Medium | BVA/EP Modul 3 pada Form UMKM; uji judul berita duplikat. | TK-03, TK-09
R-06 | Register dan Forgot Password belum ada sehingga syarat 8 fitur belum terpenuhi | Project | 4 | 5 | 20 | High | Diskusikan status 'Approved with Notes' dengan asprak; implementasikan sebelum Modul 3. | REQ-005, REQ-006
R-07 | Kode procedural dan tightly coupled menyulitkan unit test Modul 4 | Project | 3 | 4 | 12 | Medium | Fokus unit test pada fungsi helper; refactor login ke AuthService atau gunakan integration test dengan justifikasi. | TK-13
R-08 | Lingkungan uji tidak konsisten (dump SQL tidak lengkap, folder upload tidak ada, locale server) | Project | 3 | 4 | 12 | Medium | Lengkapi database.sql dan seed uji; buat folder leaders; catat versi PHP/MySQL di Test Plan. | TK-10, TK-16
R-09 | XSS tersimpan pada konten berita/UMKM jika output publik tidak di-escape | Product | 4 | 3 | 12 | Medium | Uji input <script> pada judul/konten dan lihat halaman publik (Modul 6). | C17

## SHEET: M2_SRS

Modul 2 - SRS Awal (Role Admin)
Status 'BELUM ADA' = requirement usulan untuk melengkapi syarat fitur autentikasi.
REQ ID | Feature Set | Pernyataan requirement | Status implementasi | Sumber
REQ-001 | FS-01 Authentication | Sistem harus mengizinkan admin login dengan username dan password valid, lalu mengarahkan ke dashboard. | Ada | admin/index.php
REQ-002 | FS-01 Authentication | Sistem harus menolak kredensial tidak valid dengan pesan 'Username atau password yang Anda masukkan salah.' tanpa membedakan username/password yang salah. | Ada | admin/index.php
REQ-003 | FS-01 Authentication | Sistem harus mengalihkan pengguna tanpa sesi admin ke halaman login saat mengakses halaman admin. | Ada | admin/auth.php
REQ-004 | FS-01 Authentication | Sistem harus mengizinkan admin logout dan menghancurkan sesi. | Ada | admin/logout.php
REQ-005 | FS-01 Authentication | Sistem harus menyediakan Register akun admin: username unik 4-50 karakter, nama lengkap wajib, password minimal 8 karakter, konfirmasi password sama. | BELUM ADA (usulan) | Saat ini admin dibuat via buat_admin.php
REQ-006 | FS-01 Authentication | Sistem harus menyediakan Forgot Password: tautan reset dikirim ke email terdaftar, token sekali pakai, berlaku 30 menit. | BELUM ADA (usulan) | Tabel admin belum punya kolom email
REQ-007 | FS-02 Dashboard | Dashboard harus menampilkan total berita, UMKM, fasilitas, dan jumlah pesan belum dibaca sesuai data database. | Ada | admin/dashboard.php
REQ-008 | FS-03 Berita Management | Admin dapat menambah berita; judul dan konten wajib; slug dibuat otomatis dari judul dan harus unik. | Ada | admin/berita_form.php
REQ-009 | FS-03 Berita Management | Gambar berita hanya jpg/jpeg/png dengan ukuran kurang dari 2.000.000 byte. | Ada | admin/berita_form.php
REQ-010 | FS-03 Berita Management | Admin dapat mengedit dan menghapus berita. | Ada | berita_form.php, berita_hapus.php
REQ-011 | FS-03 Berita Management | Berita berstatus draft/published; hanya published tampil di halaman publik. | Ada | berita_form.php, berita.php
REQ-012 | FS-04 UMKM Management | Admin dapat menambah/mengedit UMKM; nama usaha dan kategori wajib; kategori salah satu dari kuliner, kerajinan, hiburan, jasa, toko. | Ada | admin/umkm_form.php
REQ-013 | FS-04 UMKM Management | Batas data UMKM: nama usaha maksimal 100 karakter, kontak maksimal 20 karakter, email berformat valid, gambar mengikuti aturan REQ-009. | Sebagian | Validasi panjang/email belum ada di kode
REQ-014 | FS-04 UMKM Management | Admin dapat menghapus UMKM dan mengubah status aktif/nonaktif; hanya aktif tampil di publik. | Ada | umkm_hapus.php, index.php
REQ-015 | FS-05 Fasilitas Management | Admin dapat CRUD fasilitas; nama dan kategori wajib; status salah satu dari aktif, tidak aktif, perbaikan. | Ada | admin/fasilitas_form.php
REQ-016 | FS-06 Profil Desa Content Mgmt | Admin dapat CRUD pengurus; nama dan jabatan wajib; urutan tampilan bilangan bulat; foto jpg/jpeg/png < 2.000.000 byte. | Ada | admin/pengurus_form.php
REQ-017 | FS-06 Profil Desa Content Mgmt | Admin dapat CRUD pencapaian; judul wajib; tahun dan urutan bilangan bulat. | Ada | admin/pencapaian_form.php
REQ-018 | FS-06 Profil Desa Content Mgmt | Admin dapat CRUD kegiatan rutin; nama kegiatan wajib. | Ada | admin/kegiatan_rutin_form.php
REQ-019 | FS-06 Profil Desa Content Mgmt | Admin dapat CRUD keunggulan; judul dan deskripsi wajib. | Ada | admin/keunggulan_form.php
REQ-020 | FS-07 Contact Message Mgmt | Daftar pesan masuk ditampilkan dari yang terbaru. | Ada | admin/kontak_masuk.php
REQ-021 | FS-07 Contact Message Mgmt | Admin dapat menandai pesan sudah dibaca dan menghapus pesan. | Ada | kontak_masuk.php, kontak_hapus.php
REQ-022 | FS-08 Website Settings | Admin dapat menyimpan pengaturan teks website. | Ada | admin/pengaturan.php
REQ-023 | FS-08 Website Settings | Upload gambar sejarah/tradisi hanya berupa gambar (jpeg/png/gif) maksimal 2 MB. | Ada | admin/pengaturan.php

## SHEET: M2_TDS

Modul 2 - Test Design Specification
Identifier = TCON-xx. Prioritas: High/Medium/Low (lihat M2 modul 3.3).
A. Feature Set
FS ID | Nama | Deskripsi | Jumlah kondisi | Kondisi High
FS-01 | Authentication | Login, Logout, Register, Forgot Password | 15 | 10
FS-02 | Dashboard | Statistik ringkas admin | 1 | 0
FS-03 | Berita Management | CRUD berita, upload gambar, status draft/published | 10 | 4
FS-04 | UMKM Management | CRUD UMKM, kategori, kontak, email, gambar | 7 | 3
FS-05 | Fasilitas Management | CRUD fasilitas, status 3 nilai | 4 | 0
FS-06 | Profil Desa Content Mgmt | Pengurus, Pencapaian, Kegiatan Rutin, Keunggulan | 7 | 0
FS-07 | Contact Message Mgmt | Pesan masuk: lihat, tandai dibaca, hapus | 3 | 0
FS-08 | Website Settings | Konfigurasi teks + upload gambar sejarah/tradisi | 4 | 1
B. Test Condition dan Coverage Item
Identifier | Feature Set | Requirement | Test Condition | Coverage Item | Priority | Status fitur
TCON-01 | FS-01 Authentication | REQ-001 | Login dengan username & password valid | CI-01 Form Login; Sesi admin | High | Ada
TCON-02 | FS-01 Authentication | REQ-002 | Password salah | CI-02 Field Password; Pesan error login | High | Ada
TCON-03 | FS-01 Authentication | REQ-002 | Username tidak terdaftar | CI-03 Field Username | High | Ada
TCON-04 | FS-01 Authentication | REQ-002 | Field kosong dikirim (bypass atribut required) | CI-04 Validasi server pada login | Medium | Ada
TCON-05 | FS-01 Authentication | REQ-002 | Injeksi SQL pada username | CI-05 Prepared statement login | High | Ada
TCON-06 | FS-01 Authentication | REQ-003 | Akses halaman admin tanpa login | CI-06 auth.php | High | Ada
TCON-07 | FS-01 Authentication | REQ-003 | Buka halaman login saat sudah login | CI-07 Redirect login ke dashboard | Low | Ada
TCON-08 | FS-01 Authentication | REQ-004 | Logout menghancurkan sesi | CI-08 logout.php; Sesi admin | High | Ada
TCON-09 | FS-01 Authentication | REQ-005 | Register dengan data valid | CI-09 Form Register | High | Planned
TCON-10 | FS-01 Authentication | REQ-005 | Register dengan username sudah terdaftar | CI-10 Keunikan username | High | Planned
TCON-11 | FS-01 Authentication | REQ-005 | Konfirmasi password tidak sama | CI-11 Field Konfirmasi Password | Medium | Planned
TCON-12 | FS-01 Authentication | REQ-005 | Password kurang dari 8 karakter | CI-12 Aturan panjang password | Medium | Planned
TCON-13 | FS-01 Authentication | REQ-006 | Forgot Password dengan email terdaftar | CI-13 Form Forgot Password; Token reset | High | Planned
TCON-14 | FS-01 Authentication | REQ-006 | Forgot Password dengan email tidak terdaftar | CI-14 Pesan netral reset | Medium | Planned
TCON-15 | FS-01 Authentication | REQ-006 | Token reset kedaluwarsa / dipakai ulang | CI-15 Validitas token | High | Planned
TCON-16 | FS-02 Dashboard | REQ-007 | Statistik dashboard sesuai data | CI-16 Widget total berita/UMKM/fasilitas/pesan baru | Medium | Ada
TCON-17 | FS-03 Berita Management | REQ-008 | Tambah berita valid | CI-17 Form Berita; Field Judul; Field Konten | High | Ada
TCON-18 | FS-03 Berita Management | REQ-008 | Judul kosong | CI-18 Field Judul | Medium | Ada
TCON-19 | FS-03 Berita Management | REQ-008 | Konten kosong | CI-19 Field Konten | Medium | Ada
TCON-20 | FS-03 Berita Management | REQ-008 | Judul duplikat (slug sama) | CI-20 Keunikan slug | High | Ada
TCON-21 | FS-03 Berita Management | REQ-009 | Upload gambar valid | CI-21 Field Gambar; Validasi ekstensi dan ukuran | Medium | Ada
TCON-22 | FS-03 Berita Management | REQ-009 | Ekstensi gambar tidak diizinkan | CI-22 Validasi ekstensi | High | Ada
TCON-23 | FS-03 Berita Management | REQ-009 | Ukuran gambar 2 MB atau lebih | CI-23 Validasi ukuran gambar | Medium | Ada
TCON-24 | FS-03 Berita Management | REQ-010 | Edit berita dan ganti gambar | CI-24 Mode edit; Penggantian gambar | Medium | Ada
TCON-25 | FS-03 Berita Management | REQ-010 | Hapus berita (id valid dan tidak valid) | CI-25 berita_hapus.php | High | Ada
TCON-26 | FS-03 Berita Management | REQ-011 | Ubah status draft/published | CI-26 Status berita; Halaman publik | Medium | Ada
TCON-27 | FS-04 UMKM Management | REQ-012 | Tambah UMKM valid untuk tiap kategori | CI-27 Form UMKM; Field Kategori | High | Ada
TCON-28 | FS-04 UMKM Management | REQ-012 | Nama usaha kosong | CI-28 Field Nama Usaha | High | Ada
TCON-29 | FS-04 UMKM Management | REQ-013 | Nama usaha lebih dari 100 karakter | CI-29 Batas panjang nama usaha | Medium | Ada
TCON-30 | FS-04 UMKM Management | REQ-013 | Kontak lebih dari 20 karakter | CI-30 Batas panjang kontak | Medium | Ada
TCON-31 | FS-04 UMKM Management | REQ-013 | Format email tidak valid | CI-31 Validasi email | Medium | Ada
TCON-32 | FS-04 UMKM Management | REQ-013 | Gambar UMKM tidak valid saat simpan | CI-32 Penanganan error upload UMKM | High | Ada
TCON-33 | FS-04 UMKM Management | REQ-014 | Hapus UMKM dan ubah status nonaktif | CI-33 umkm_hapus.php; Status UMKM | Medium | Ada
TCON-34 | FS-05 Fasilitas Management | REQ-015 | Tambah fasilitas valid | CI-34 Form Fasilitas | Medium | Ada
TCON-35 | FS-05 Fasilitas Management | REQ-015 | Nama atau kategori kosong | CI-35 Field Nama/Kategori Fasilitas | Medium | Ada
TCON-36 | FS-05 Fasilitas Management | REQ-015 | Status fasilitas tiga nilai | CI-36 Status Fasilitas | Medium | Ada
TCON-37 | FS-05 Fasilitas Management | REQ-015 | Hapus fasilitas | CI-37 fasilitas_hapus.php | Low | Ada
TCON-38 | FS-06 Profil Desa Content Mgmt | REQ-016 | Tambah pengurus valid dengan foto | CI-38 Form Pengurus; Folder foto pengurus | Medium | Ada
TCON-39 | FS-06 Profil Desa Content Mgmt | REQ-016 | Nama atau jabatan kosong | CI-39 Field Nama/Jabatan Pengurus | Medium | Ada
TCON-40 | FS-06 Profil Desa Content Mgmt | REQ-016 | Urutan tampilan non-angka atau negatif | CI-40 Field Urutan Tampilan | Low | Ada
TCON-41 | FS-06 Profil Desa Content Mgmt | REQ-016 | Hapus pengurus beserta foto | CI-41 pengurus_hapus.php | Medium | Ada
TCON-42 | FS-06 Profil Desa Content Mgmt | REQ-017 | Pencapaian valid dan judul kosong | CI-42 Form Pencapaian | Medium | Ada
TCON-43 | FS-06 Profil Desa Content Mgmt | REQ-018 | Kegiatan rutin valid dan nama kosong | CI-43 Form Kegiatan Rutin | Low | Ada
TCON-44 | FS-06 Profil Desa Content Mgmt | REQ-019 | Keunggulan valid dan judul/deskripsi kosong | CI-44 Form Keunggulan | Low | Ada
TCON-45 | FS-07 Contact Message Mgmt | REQ-020 | Daftar pesan urut terbaru | CI-45 Daftar Pesan Masuk | Medium | Ada
TCON-46 | FS-07 Contact Message Mgmt | REQ-021 | Tandai pesan sudah dibaca | CI-46 Status baca pesan | Medium | Ada
TCON-47 | FS-07 Contact Message Mgmt | REQ-021 | Hapus pesan (id valid dan tidak valid) | CI-47 kontak_hapus.php | Medium | Ada
TCON-48 | FS-08 Website Settings | REQ-022 | Simpan pengaturan teks | CI-48 Form Pengaturan | Medium | Ada
TCON-49 | FS-08 Website Settings | REQ-023 | Upload gambar sejarah/tradisi valid | CI-49 Upload gambar pengaturan | Medium | Ada
TCON-50 | FS-08 Website Settings | REQ-023 | Upload file non-gambar berkedok gambar | CI-50 Validasi tipe file pengaturan | High | Ada
TCON-51 | FS-08 Website Settings | REQ-023 | Ukuran gambar lebih dari 2 MB | CI-51 Validasi ukuran pengaturan | Low | Ada

## SHEET: M2_TTM

Modul 2 - Test Traceability Matrix
Requirement -> Feature Set -> Test Condition -> Coverage Item (struktur mengikuti Modul 2, bagian 4.3).
Requirement | Feature Set | Test Condition | Coverage Item | Priority
REQ-001 | FS-01 Authentication | TCON-01 Login dengan username & password valid | CI-01 Form Login; Sesi admin | High
REQ-002 | FS-01 Authentication | TCON-02 Password salah | CI-02 Field Password; Pesan error login | High
REQ-002 | FS-01 Authentication | TCON-03 Username tidak terdaftar | CI-03 Field Username | High
REQ-002 | FS-01 Authentication | TCON-04 Field kosong dikirim (bypass atribut required) | CI-04 Validasi server pada login | Medium
REQ-002 | FS-01 Authentication | TCON-05 Injeksi SQL pada username | CI-05 Prepared statement login | High
REQ-003 | FS-01 Authentication | TCON-06 Akses halaman admin tanpa login | CI-06 auth.php | High
REQ-003 | FS-01 Authentication | TCON-07 Buka halaman login saat sudah login | CI-07 Redirect login ke dashboard | Low
REQ-004 | FS-01 Authentication | TCON-08 Logout menghancurkan sesi | CI-08 logout.php; Sesi admin | High
REQ-005 | FS-01 Authentication | TCON-09 Register dengan data valid | CI-09 Form Register | High
REQ-005 | FS-01 Authentication | TCON-10 Register dengan username sudah terdaftar | CI-10 Keunikan username | High
REQ-005 | FS-01 Authentication | TCON-11 Konfirmasi password tidak sama | CI-11 Field Konfirmasi Password | Medium
REQ-005 | FS-01 Authentication | TCON-12 Password kurang dari 8 karakter | CI-12 Aturan panjang password | Medium
REQ-006 | FS-01 Authentication | TCON-13 Forgot Password dengan email terdaftar | CI-13 Form Forgot Password; Token reset | High
REQ-006 | FS-01 Authentication | TCON-14 Forgot Password dengan email tidak terdaftar | CI-14 Pesan netral reset | Medium
REQ-006 | FS-01 Authentication | TCON-15 Token reset kedaluwarsa / dipakai ulang | CI-15 Validitas token | High
REQ-007 | FS-02 Dashboard | TCON-16 Statistik dashboard sesuai data | CI-16 Widget total berita/UMKM/fasilitas/pesan baru | Medium
REQ-008 | FS-03 Berita Management | TCON-17 Tambah berita valid | CI-17 Form Berita; Field Judul; Field Konten | High
REQ-008 | FS-03 Berita Management | TCON-18 Judul kosong | CI-18 Field Judul | Medium
REQ-008 | FS-03 Berita Management | TCON-19 Konten kosong | CI-19 Field Konten | Medium
REQ-008 | FS-03 Berita Management | TCON-20 Judul duplikat (slug sama) | CI-20 Keunikan slug | High
REQ-009 | FS-03 Berita Management | TCON-21 Upload gambar valid | CI-21 Field Gambar; Validasi ekstensi dan ukuran | Medium
REQ-009 | FS-03 Berita Management | TCON-22 Ekstensi gambar tidak diizinkan | CI-22 Validasi ekstensi | High
REQ-009 | FS-03 Berita Management | TCON-23 Ukuran gambar 2 MB atau lebih | CI-23 Validasi ukuran gambar | Medium
REQ-010 | FS-03 Berita Management | TCON-24 Edit berita dan ganti gambar | CI-24 Mode edit; Penggantian gambar | Medium
REQ-010 | FS-03 Berita Management | TCON-25 Hapus berita (id valid dan tidak valid) | CI-25 berita_hapus.php | High
REQ-011 | FS-03 Berita Management | TCON-26 Ubah status draft/published | CI-26 Status berita; Halaman publik | Medium
REQ-012 | FS-04 UMKM Management | TCON-27 Tambah UMKM valid untuk tiap kategori | CI-27 Form UMKM; Field Kategori | High
REQ-012 | FS-04 UMKM Management | TCON-28 Nama usaha kosong | CI-28 Field Nama Usaha | High
REQ-013 | FS-04 UMKM Management | TCON-29 Nama usaha lebih dari 100 karakter | CI-29 Batas panjang nama usaha | Medium
REQ-013 | FS-04 UMKM Management | TCON-30 Kontak lebih dari 20 karakter | CI-30 Batas panjang kontak | Medium
REQ-013 | FS-04 UMKM Management | TCON-31 Format email tidak valid | CI-31 Validasi email | Medium
REQ-013 | FS-04 UMKM Management | TCON-32 Gambar UMKM tidak valid saat simpan | CI-32 Penanganan error upload UMKM | High
REQ-014 | FS-04 UMKM Management | TCON-33 Hapus UMKM dan ubah status nonaktif | CI-33 umkm_hapus.php; Status UMKM | Medium
REQ-015 | FS-05 Fasilitas Management | TCON-34 Tambah fasilitas valid | CI-34 Form Fasilitas | Medium
REQ-015 | FS-05 Fasilitas Management | TCON-35 Nama atau kategori kosong | CI-35 Field Nama/Kategori Fasilitas | Medium
REQ-015 | FS-05 Fasilitas Management | TCON-36 Status fasilitas tiga nilai | CI-36 Status Fasilitas | Medium
REQ-015 | FS-05 Fasilitas Management | TCON-37 Hapus fasilitas | CI-37 fasilitas_hapus.php | Low
REQ-016 | FS-06 Profil Desa Content Mgmt | TCON-38 Tambah pengurus valid dengan foto | CI-38 Form Pengurus; Folder foto pengurus | Medium
REQ-016 | FS-06 Profil Desa Content Mgmt | TCON-39 Nama atau jabatan kosong | CI-39 Field Nama/Jabatan Pengurus | Medium
REQ-016 | FS-06 Profil Desa Content Mgmt | TCON-40 Urutan tampilan non-angka atau negatif | CI-40 Field Urutan Tampilan | Low
REQ-016 | FS-06 Profil Desa Content Mgmt | TCON-41 Hapus pengurus beserta foto | CI-41 pengurus_hapus.php | Medium
REQ-017 | FS-06 Profil Desa Content Mgmt | TCON-42 Pencapaian valid dan judul kosong | CI-42 Form Pencapaian | Medium
REQ-018 | FS-06 Profil Desa Content Mgmt | TCON-43 Kegiatan rutin valid dan nama kosong | CI-43 Form Kegiatan Rutin | Low
REQ-019 | FS-06 Profil Desa Content Mgmt | TCON-44 Keunggulan valid dan judul/deskripsi kosong | CI-44 Form Keunggulan | Low
REQ-020 | FS-07 Contact Message Mgmt | TCON-45 Daftar pesan urut terbaru | CI-45 Daftar Pesan Masuk | Medium
REQ-021 | FS-07 Contact Message Mgmt | TCON-46 Tandai pesan sudah dibaca | CI-46 Status baca pesan | Medium
REQ-021 | FS-07 Contact Message Mgmt | TCON-47 Hapus pesan (id valid dan tidak valid) | CI-47 kontak_hapus.php | Medium
REQ-022 | FS-08 Website Settings | TCON-48 Simpan pengaturan teks | CI-48 Form Pengaturan | Medium
REQ-023 | FS-08 Website Settings | TCON-49 Upload gambar sejarah/tradisi valid | CI-49 Upload gambar pengaturan | Medium
REQ-023 | FS-08 Website Settings | TCON-50 Upload file non-gambar berkedok gambar | CI-50 Validasi tipe file pengaturan | High
REQ-023 | FS-08 Website Settings | TCON-51 Ukuran gambar lebih dari 2 MB | CI-51 Validasi ukuran pengaturan | Low

## SHEET: 01_Proyek

Modul 3 - 01_Proyek: Identitas Proyek dan Review Test Basis
Proyek / Platform / Role | Website Company Profile RW 07 Temas / Web / Admin
Fitur yang diuji (BVA & EP) | Form Tambah/Edit UMKM (admin/umkm_form.php)
Test basis | REQ-012, REQ-013, REQ-009 pada M2_SRS; skema tabel umkm.
Aturan tiap field | nama_usaha: wajib, 1-100 karakter. kontak: opsional, 1-20 karakter. email: opsional, format email valid. kategori: salah satu dari kuliner/kerajinan/hiburan/jasa/toko. gambar: jpg/jpeg/png, ukuran < 2.000.000 byte (maksimal diterima 1.999.999 byte).
Kelas keluaran | Diterima dan tersimpan; ditolak dengan pesan kesalahan menunjuk field dan aturan.
Asumsi | Batas panjang mengikuti skema database (varchar 100/20) dan dicantumkan di SRS REQ-013; aplikasi saat ini belum memvalidasinya (lihat TK-09).

## SHEET: 02_BVA

Modul 3 - 02_BVA: Form UMKM (n = 3)
Derivasi: 5n kandidat -> hapus n-1 duplikat -> konfirmasi 4n+1.
A. Domain dan lima nilai batas
Var | Input | Min | Min+ | Nominal | Max- | Max | Catatan
a | Panjang nama_usaha (karakter) | 1 | 2 | 50 | 99 | 100
b | Panjang kontak (karakter) | 1 | 2 | 12 | 19 | 20
c | Ukuran gambar (byte) | 100 | 101 | 1000000 | 1999998 | 1999999 | Min praktis 100 byte: file gambar valid terkecil + padding
n | 3
Kandidat mentah 5n | 15
Duplikat n-1 | 2
Unik = 5n-(n-1) | 13
Rumus 4n+1 | 13
Jumlah TC final (tabel C) | 13 | OK: sama dengan 4n+1
B. 15 kandidat mentah dan keputusan deduplikasi
Raw ID | a (nama) | b (kontak) | c (byte) | Expected | Keputusan
1 | 1 | 12 | 1000000 | Diterima & tersimpan | Keep
2 | 2 | 12 | 1000000 | Diterima & tersimpan | Keep
3 | 50 | 12 | 1000000 | Diterima & tersimpan | Keep: nominal representatif
4 | 99 | 12 | 1000000 | Diterima & tersimpan | Keep
5 | 100 | 12 | 1000000 | Diterima & tersimpan | Keep
6 | 50 | 1 | 1000000 | Diterima & tersimpan | Keep
7 | 50 | 2 | 1000000 | Diterima & tersimpan | Keep
8 | 50 | 12 | 1000000 | Diterima & tersimpan | Remove: duplikat ID 3
9 | 50 | 19 | 1000000 | Diterima & tersimpan | Keep
10 | 50 | 20 | 1000000 | Diterima & tersimpan | Keep
11 | 50 | 12 | 100 | Diterima & tersimpan | Keep
12 | 50 | 12 | 101 | Diterima & tersimpan | Keep
13 | 50 | 12 | 1000000 | Diterima & tersimpan | Remove: duplikat ID 3
14 | 50 | 12 | 1999998 | Diterima & tersimpan | Keep
15 | 50 | 12 | 1999999 | Diterima & tersimpan | Keep
C. 13 kasus final
Test Case | Batas | a | b | c | Expected
TC-BVA-01 | Min a | 1 | 12 | 1000000 | Diterima & tersimpan
TC-BVA-02 | Min+ a | 2 | 12 | 1000000 | Diterima & tersimpan
TC-BVA-03 | Max- a | 99 | 12 | 1000000 | Diterima & tersimpan
TC-BVA-04 | Max a | 100 | 12 | 1000000 | Diterima & tersimpan
TC-BVA-05 | Min b | 50 | 1 | 1000000 | Diterima & tersimpan
TC-BVA-06 | Min+ b | 50 | 2 | 1000000 | Diterima & tersimpan
TC-BVA-07 | Max- b | 50 | 19 | 1000000 | Diterima & tersimpan
TC-BVA-08 | Max b | 50 | 20 | 1000000 | Diterima & tersimpan
TC-BVA-09 | Min c | 50 | 12 | 100 | Diterima & tersimpan
TC-BVA-10 | Min+ c | 50 | 12 | 101 | Diterima & tersimpan
TC-BVA-11 | Max- c | 50 | 12 | 1999998 | Diterima & tersimpan
TC-BVA-12 | Max c | 50 | 12 | 1999999 | Diterima & tersimpan
TC-BVA-13 | Nominal | 50 | 12 | 1000000 | Diterima & tersimpan

## SHEET: 03_EP

Modul 3 - 03_EP: Form UMKM, Weak Robust
Satu partisi invalid per kasus; kelas keluaran valid diwakili satu nilai per kategori.
A. Partisi
Input | Partisi | Aturan / rentang | Status | Representatif | Alasan masuk partisi
nama_usaha | P-NAMA-V | 1-100 karakter, tidak kosong | Valid | 'Warung Bu Siti' (14 karakter) | Memenuhi wajib isi dan batas varchar(100)
nama_usaha | P-NAMA-I1 | Kosong | Invalid | '' (kosong) | Melanggar aturan wajib isi
nama_usaha | P-NAMA-I2 | Lebih dari 100 karakter | Invalid | 101 karakter 'A' | Melampaui batas varchar(100)
kontak | P-KONTAK-V | Kosong atau 1-20 karakter | Valid | 081234567890 | Opsional; dalam batas varchar(20)
kontak | P-KONTAK-I | Lebih dari 20 karakter | Invalid | 21 digit | Melampaui batas varchar(20)
email | P-EMAIL-V | Kosong atau berformat email | Valid | budi@contoh.com | Format email benar
email | P-EMAIL-I | Tidak berformat email | Invalid | budi@ | Melanggar format email
kategori | P-KAT-V1 | kuliner | Valid | kuliner | Nilai enum sah
kategori | P-KAT-V2 | kerajinan | Valid | kerajinan | Nilai enum sah
kategori | P-KAT-V3 | hiburan | Valid | hiburan | Nilai enum sah
kategori | P-KAT-V4 | jasa | Valid | jasa | Nilai enum sah
kategori | P-KAT-V5 | toko | Valid | toko | Nilai enum sah
kategori | P-KAT-I | Di luar lima nilai enum | Invalid | otomotif (POST dimanipulasi) | Bukan anggota enum kategori
gambar | P-GBR-V | jpg/jpeg/png dan ukuran < 2.000.000 byte | Valid | JPG 500 KB | Lolos ekstensi dan ukuran
gambar | P-GBR-I1 | Ekstensi selain jpg/jpeg/png | Invalid | file .gif | Melanggar aturan ekstensi
gambar | P-GBR-I2 | Ukuran 2.000.000 byte atau lebih | Invalid | JPG 2.500.000 byte | Melanggar batas ukuran
Jumlah partisi |  | 16
Partisi valid |  | 9
Partisi invalid |  | 7
B. Kasus Weak Robust (12 kasus = 5 valid + 7 invalid)
Test Case | Kondisi | Partisi |  | Representatif / data | Expected
TC-EP-01 | TCON-27 | P-KAT-V1 (kuliner) |  | Semua field valid; kategori=kuliner | Tersimpan; tampil di daftar
TC-EP-02 | TCON-27 | P-KAT-V2 (kerajinan) |  | Semua field valid; kategori=kerajinan | Tersimpan; tampil di daftar
TC-EP-03 | TCON-27 | P-KAT-V3 (hiburan) |  | Semua field valid; kategori=hiburan | Tersimpan; tampil di daftar
TC-EP-04 | TCON-27 | P-KAT-V4 (jasa) |  | Semua field valid; kategori=jasa | Tersimpan; tampil di daftar
TC-EP-05 | TCON-27 | P-KAT-V5 (toko) |  | Semua field valid; kategori=toko | Tersimpan; tampil di daftar
TC-EP-06 | TCON-28 | P-NAMA-I1 |  | nama_usaha kosong; lainnya valid | Ditolak: 'Nama Usaha dan Kategori wajib diisi.'
TC-EP-07 | TCON-29 | P-NAMA-I2 |  | nama_usaha 101 karakter; lainnya valid | Ditolak: pesan batas 100 karakter; tidak tersimpan
TC-EP-08 | TCON-30 | P-KONTAK-I |  | kontak 21 digit; lainnya valid | Ditolak: pesan batas 20 karakter; tidak tersimpan
TC-EP-09 | TCON-31 | P-EMAIL-I |  | email 'budi@'; lainnya valid | Ditolak: pesan format email; tidak tersimpan
TC-EP-10 | TCON-27 | P-KAT-I |  | kategori 'otomotif'; lainnya valid | Ditolak: kategori tidak valid; tidak tersimpan
TC-EP-11 | TCON-32 | P-GBR-I1 |  | gambar .gif; lainnya valid | Ditolak: tipe file tidak diizinkan; tidak tersimpan
TC-EP-12 | TCON-32 | P-GBR-I2 |  | gambar 2.500.000 byte; lainnya valid | Ditolak: ukuran terlalu besar; tidak tersimpan
Total kasus |  | 12
Catatan |  | Weak Robust tidak punya rumus tetap seperti 4n+1; total = kelas keluaran valid (5 kategori) + partisi invalid tiap field.

## SHEET: 04_Rancangan_dan_Eksekusi

Modul 3 - 04_Rancangan_dan_Eksekusi
Kolom kuning diisi saat eksekusi. Kolom 'Catatan analisis kode' hanya prediksi dari code review, bukan hasil eksekusi.
Test Case ID | Kondisi (TCON) | Requirement | Teknik & coverage | Prasyarat | Data uji | Langkah | Hasil diharapkan | Catatan analisis kode (prediksi) | Hasil aktual | Status | Tanggal | Tester | Evidence (link) | Incident ID
TC-FN-01 | TCON-01 | REQ-001 | Fungsional (Black-box); Form Login; Sesi admin | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | username: admin uji; password: valid | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Redirect ke dashboard.php; tampil 'Selamat Datang, <nama lengkap>!'
TC-FN-02 | TCON-02 | REQ-002 | Fungsional (Black-box); Field Password; Pesan error login | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | username valid; password salah | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Tetap di halaman login; pesan error standar; tidak ada sesi
TC-FN-03 | TCON-03 | REQ-002 | Fungsional (Black-box); Field Username | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | tidakada / Abc12345 | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Pesan error sama dengan password salah (tidak membocorkan akun) | TK-06: collation general_ci membuat username tidak peka huruf besar/kecil.
TC-FN-04 | TCON-04 | REQ-002 | Fungsional (Black-box); Validasi server pada login | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | POST username='' dan password='' via DevTools | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Ditolak dengan pesan error; tidak ada sesi | TK-18: tidak ada pembatasan percobaan login.
TC-FN-05 | TCON-05 | REQ-002 | Fungsional (Black-box); Prepared statement login | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | username: ' OR '1'='1' -- | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Login gagal; tidak ada sesi
TC-FN-06 | TCON-06 | REQ-003 | Fungsional (Black-box); auth.php | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | Buka langsung /admin/dashboard.php tanpa sesi | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Redirect ke admin/index.php | Terkait TK-01: buat_admin.php dapat diakses publik.
TC-FN-07 | TCON-07 | REQ-003 | Fungsional (Black-box); Redirect login ke dashboard | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | Buka /admin/index.php saat sesi aktif | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Redirect ke dashboard.php
TC-FN-08 | TCON-08 | REQ-004 | Fungsional (Black-box); logout.php; Sesi admin | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | Klik Logout, lalu tombol Back browser | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Redirect ke login; Back tidak membuka data admin
TC-FN-09 | TCON-09 | REQ-005 | Fungsional (Black-box); Form Register | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | admin02 / Admin Dua / Admin1234 / konfirmasi sama | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Akun terbentuk dan dapat login (fitur belum ada) | Fitur belum ada: implementasikan dulu (Modul 1 FTR-2).
TC-FN-10 | TCON-10 | REQ-005 | Fungsional (Black-box); Keunikan username | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | username: admin | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Ditolak; pesan username sudah dipakai | Fitur belum ada: implementasikan dulu (Modul 1 FTR-2).
TC-FN-11 | TCON-11 | REQ-005 | Fungsional (Black-box); Field Konfirmasi Password | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | Admin1234 vs Admin12345 | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Ditolak; pesan konfirmasi tidak cocok | Fitur belum ada: implementasikan dulu (Modul 1 FTR-2).
TC-FN-12 | TCON-12 | REQ-005 | Fungsional (Black-box); Aturan panjang password | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | Ab1 | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Ditolak; pesan panjang minimal | Fitur belum ada: implementasikan dulu (Modul 1 FTR-2).
TC-FN-13 | TCON-13 | REQ-006 | Fungsional (Black-box); Form Forgot Password; Token reset | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | email admin terdaftar | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Tautan reset dikirim; password baru bisa dipakai login | Fitur belum ada: implementasikan dulu (Modul 1 FTR-2).
TC-FN-14 | TCON-14 | REQ-006 | Fungsional (Black-box); Pesan netral reset | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | email asing@contoh.com | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Pesan netral yang sama (tidak membocorkan akun) | Fitur belum ada: implementasikan dulu (Modul 1 FTR-2).
TC-FN-15 | TCON-15 | REQ-006 | Fungsional (Black-box); Validitas token | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. | Token > 30 menit; token yang sudah dipakai | 1. Buka /admin/index.php (atau URL terkait). 2. Masukkan data uji. 3. Kirim form/lakukan aksi. 4. Amati halaman, pesan, dan sesi. | Ditolak; diminta mengajukan reset baru | Fitur belum ada: implementasikan dulu (Modul 1 FTR-2).
TC-FN-16 | TCON-16 | REQ-007 | Fungsional (Black-box); Widget total berita/UMKM/fasilitas/pesan baru | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Bandingkan angka widget dengan jumlah baris di tabel | 1. Login sebagai admin. 2. Buka Dashboard. 3. Bandingkan angka widget dengan data tabel terkait. | Angka widget sama dengan data database
TC-FN-17 | TCON-17 | REQ-008 | Fungsional (Black-box); Form Berita; Field Judul; Field Konten | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | judul 'Kerja Bakti Agustus'; konten teks; kategori 'Kegiatan Warga'; status published | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Tersimpan; muncul di daftar; slug 'kerja-bakti-agustus'
TC-FN-18 | TCON-18 | REQ-008 | Fungsional (Black-box); Field Judul | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | judul kosong; konten terisi | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan 'Judul dan Konten wajib diisi.'; data tidak tersimpan | TK-04: tidak ada trim; input spasi saja lolos pengecekan empty().
TC-FN-19 | TCON-19 | REQ-008 | Fungsional (Black-box); Field Konten | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | judul terisi; konten kosong | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan 'Judul dan Konten wajib diisi.'; data tidak tersimpan
TC-FN-20 | TCON-20 | REQ-008 | Fungsional (Black-box); Keunikan slug | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Simpan dua berita dengan judul identik | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Ditolak dengan pesan terkendali (bukan error fatal) | TK-03: INSERT tanpa try/catch; UNIQUE slug berpotensi error fatal.
TC-FN-21 | TCON-21 | REQ-009 | Fungsional (Black-box); Field Gambar; Validasi ekstensi dan ukuran | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | JPG 500 KB | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Tersimpan; gambar tampil di daftar/publik
TC-FN-22 | TCON-22 | REQ-009 | Fungsional (Black-box); Validasi ekstensi | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | file .gif, .pdf, dan .php | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan 'Tipe file tidak diizinkan...'; data tidak tersimpan
TC-FN-23 | TCON-23 | REQ-009 | Fungsional (Black-box); Validasi ukuran gambar | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | JPG 2.500.000 byte | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan 'Ukuran file terlalu besar. Maksimal 2MB.'; tidak tersimpan
TC-FN-24 | TCON-24 | REQ-010 | Fungsional (Black-box); Mode edit; Penggantian gambar | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Ubah judul + unggah gambar baru | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Data terbarui; file gambar lama terhapus dari folder
TC-FN-25 | TCON-25 | REQ-010 | Fungsional (Black-box); berita_hapus.php | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Hapus berita; akses berita_hapus.php?id=abc | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Baris hilang; id tidak valid ditangani tanpa error; file gambar ikut bersih | TK-05: tanpa validasi id; file gambar tidak dihapus; hapus via GET.
TC-FN-26 | TCON-26 | REQ-011 | Fungsional (Black-box); Status berita; Halaman publik | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Ubah published ke draft | 1. Login sebagai admin. 2. Buka menu Berita. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Berita hilang dari berita.php publik
TC-FN-27 | TCON-27 | REQ-012 | Fungsional (Black-box); Form UMKM; Field Kategori | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | nama 'Warung Bu Siti'; kategori kuliner/kerajinan/hiburan/jasa/toko | 1. Login sebagai admin. 2. Buka menu UMKM. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Tersimpan; tampil di daftar admin dan (jika aktif) publik
TC-FN-28 | TCON-28 | REQ-012 | Fungsional (Black-box); Field Nama Usaha | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | nama_usaha kosong | 1. Login sebagai admin. 2. Buka menu UMKM. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan 'Nama Usaha dan Kategori wajib diisi.'; tidak tersimpan
TC-FN-29 | TCON-29 | REQ-013 | Fungsional (Black-box); Batas panjang nama usaha | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | 101 karakter | 1. Login sebagai admin. 2. Buka menu UMKM. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Ditolak dengan pesan batas panjang | TK-09: tidak ada validasi panjang; mode strict MySQL memicu exception tak tertangkap.
TC-FN-30 | TCON-30 | REQ-013 | Fungsional (Black-box); Batas panjang kontak | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | 21 digit | 1. Login sebagai admin. 2. Buka menu UMKM. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Ditolak dengan pesan batas panjang | TK-09: sama dengan kondisi nama usaha.
TC-FN-31 | TCON-31 | REQ-013 | Fungsional (Black-box); Validasi email | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | budi@ | 1. Login sebagai admin. 2. Buka menu UMKM. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Ditolak dengan pesan format email | TK-09: email tidak divalidasi; kemungkinan tersimpan.
TC-FN-32 | TCON-32 | REQ-013 | Fungsional (Black-box); Penanganan error upload UMKM | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | file .gif; file 2.500.000 byte | 1. Login sebagai admin. 2. Buka menu UMKM. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Error tampil dan data tidak tersimpan | TK-02: error upload ditimpa/diabaikan; data tetap tersimpan.
TC-FN-33 | TCON-33 | REQ-014 | Fungsional (Black-box); umkm_hapus.php; Status UMKM | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Set nonaktif; hapus satu data | 1. Login sebagai admin. 2. Buka menu UMKM. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Nonaktif tidak tampil di publik; hapus menghilangkan baris
TC-FN-34 | TCON-34 | REQ-015 | Fungsional (Black-box); Form Fasilitas | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | nama 'Balai RW'; kategori 'Umum' | 1. Login sebagai admin. 2. Buka menu Fasilitas. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Tersimpan dan tampil di daftar
TC-FN-35 | TCON-35 | REQ-015 | Fungsional (Black-box); Field Nama/Kategori Fasilitas | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | nama kosong; kategori kosong | 1. Login sebagai admin. 2. Buka menu Fasilitas. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan 'Nama Fasilitas dan Kategori wajib diisi.'
TC-FN-36 | TCON-36 | REQ-015 | Fungsional (Black-box); Status Fasilitas | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | aktif, tidak aktif, perbaikan | 1. Login sebagai admin. 2. Buka menu Fasilitas. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Status tersimpan dan tampil sesuai pilihan
TC-FN-37 | TCON-37 | REQ-015 | Fungsional (Black-box); fasilitas_hapus.php | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Hapus satu fasilitas | 1. Login sebagai admin. 2. Buka menu Fasilitas. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Baris hilang dari daftar
TC-FN-38 | TCON-38 | REQ-016 | Fungsional (Black-box); Form Pengurus; Folder foto pengurus | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | nama, jabatan, urutan 10, foto JPG 300 KB | 1. Login sebagai admin. 2. Buka menu Konten Halaman 'Tentang'. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Tersimpan; foto tampil | TK-10: folder assets/images/leaders/ tidak ada di repositori.
TC-FN-39 | TCON-39 | REQ-016 | Fungsional (Black-box); Field Nama/Jabatan Pengurus | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | nama kosong; jabatan kosong | 1. Login sebagai admin. 2. Buka menu Konten Halaman 'Tentang'. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan 'Nama dan Jabatan wajib diisi.'
TC-FN-40 | TCON-40 | REQ-016 | Fungsional (Black-box); Field Urutan Tampilan | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | 'abc' dan -5 | 1. Login sebagai admin. 2. Buka menu Konten Halaman 'Tentang'. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Ditolak atau dinormalisasi sesuai aturan SRS | (int) cast: 'abc' menjadi 0 tanpa penolakan.
TC-FN-41 | TCON-41 | REQ-016 | Fungsional (Black-box); pengurus_hapus.php | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Hapus pengurus berfoto | 1. Login sebagai admin. 2. Buka menu Konten Halaman 'Tentang'. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Baris hilang; file foto ikut terhapus
TC-FN-42 | TCON-42 | REQ-017 | Fungsional (Black-box); Form Pencapaian | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | judul 'Juara Lomba'; tahun 2025; lalu judul kosong | 1. Login sebagai admin. 2. Buka menu Konten Halaman 'Tentang'. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Valid tersimpan; kosong ditolak 'Judul Pencapaian wajib diisi.'
TC-FN-43 | TCON-43 | REQ-018 | Fungsional (Black-box); Form Kegiatan Rutin | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | nama 'Kerja Bakti'; lalu kosong | 1. Login sebagai admin. 2. Buka menu Konten Halaman 'Tentang'. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Valid tersimpan; kosong ditolak
TC-FN-44 | TCON-44 | REQ-019 | Fungsional (Black-box); Form Keunggulan | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | judul + deskripsi; lalu salah satu kosong | 1. Login sebagai admin. 2. Buka menu Konten Halaman 'Tentang'. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Valid tersimpan; kosong ditolak
TC-FN-45 | TCON-45 | REQ-020 | Fungsional (Black-box); Daftar Pesan Masuk | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Kirim 2 pesan dari form kontak publik | 1. Login sebagai admin. 2. Buka menu Pesan Masuk. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan terbaru muncul paling atas
TC-FN-46 | TCON-46 | REQ-021 | Fungsional (Black-box); Status baca pesan | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Klik tandai dibaca pada pesan baru | 1. Login sebagai admin. 2. Buka menu Pesan Masuk. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Status berubah; badge pesan baru di dashboard berkurang | TK-14: perubahan status via GET tanpa token CSRF.
TC-FN-47 | TCON-47 | REQ-021 | Fungsional (Black-box); kontak_hapus.php | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Hapus pesan; akses ?id=abc | 1. Login sebagai admin. 2. Buka menu Pesan Masuk. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan terhapus; id tidak valid dialihkan tanpa error | TK-14: hapus via GET tanpa token CSRF.
TC-FN-48 | TCON-48 | REQ-022 | Fungsional (Black-box); Form Pengaturan | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | Ubah alamat dan nomor telepon RW | 1. Login sebagai admin. 2. Buka menu Pengaturan. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Perubahan tampil di halaman Kontak publik | TK-08: seluruh kunci $_POST diproses ke UPDATE konfigurasi.
TC-FN-49 | TCON-49 | REQ-023 | Fungsional (Black-box); Upload gambar pengaturan | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | PNG 800 KB | 1. Login sebagai admin. 2. Buka menu Pengaturan. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Tersimpan; tampil di halaman Tentang
TC-FN-50 | TCON-50 | REQ-023 | Fungsional (Black-box); Validasi tipe file pengaturan | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | shell.php dengan Content-Type image/png | 1. Login sebagai admin. 2. Buka menu Pengaturan. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Ditolak; file tidak tersimpan di folder gambar | TK-07: tipe file hanya dicek dari MIME kiriman klien.
TC-FN-51 | TCON-51 | REQ-023 | Fungsional (Black-box); Validasi ukuran pengaturan | Aplikasi berjalan di localhost; DB rw7_temas ter-seed. Sudah login sebagai admin. | PNG 2.500.000 byte | 1. Login sebagai admin. 2. Buka menu Pengaturan. 3. Tambah/Edit/Hapus memakai data uji. 4. Simpan lalu verifikasi di daftar, halaman publik, atau DB. | Pesan ukuran terlalu besar; tidak tersimpan
TC-BVA-01 | TCON-29 | REQ-013 | BVA: variabel a = Min | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 1 karakter; kontak 12 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-02 | TCON-29 | REQ-013 | BVA: variabel a = Min+ | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 2 karakter; kontak 12 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-03 | TCON-29 | REQ-013 | BVA: variabel a = Max- | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 99 karakter; kontak 12 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-04 | TCON-29 | REQ-013 | BVA: variabel a = Max | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 100 karakter; kontak 12 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-05 | TCON-30 | REQ-013 | BVA: variabel b = Min | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 1 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-06 | TCON-30 | REQ-013 | BVA: variabel b = Min+ | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 2 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-07 | TCON-30 | REQ-013 | BVA: variabel b = Max- | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 19 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-08 | TCON-30 | REQ-013 | BVA: variabel b = Max | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 20 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-09 | TCON-23 | REQ-009 | BVA: variabel c = Min | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 12 karakter; gambar 100 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul. | Gambar min praktis 100 byte (PNG valid + padding).
TC-BVA-10 | TCON-23 | REQ-009 | BVA: variabel c = Min+ | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 12 karakter; gambar 101 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul. | Gambar min praktis 100 byte (PNG valid + padding).
TC-BVA-11 | TCON-23 | REQ-009 | BVA: variabel c = Max- | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 12 karakter; gambar 1.999.998 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-12 | TCON-23 | REQ-009 | BVA: variabel c = Max | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 12 karakter; gambar 1.999.999 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-BVA-13 | TCON-27 | REQ-012 | BVA: variabel semua = Nominal | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 50 karakter; kontak 12 karakter; gambar 1.000.000 byte; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi data uji. 3. Simpan. 4. Cek daftar UMKM. | Diterima dan tersimpan; redirect ke umkm.php; baris baru muncul.
TC-EP-01 | TCON-27 | REQ-012 | EP Weak Robust: P-KAT-V1 (kuliner) | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | Semua field valid; kategori=kuliner | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Tersimpan; tampil di daftar
TC-EP-02 | TCON-27 | REQ-012 | EP Weak Robust: P-KAT-V2 (kerajinan) | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | Semua field valid; kategori=kerajinan | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Tersimpan; tampil di daftar
TC-EP-03 | TCON-27 | REQ-012 | EP Weak Robust: P-KAT-V3 (hiburan) | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | Semua field valid; kategori=hiburan | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Tersimpan; tampil di daftar
TC-EP-04 | TCON-27 | REQ-012 | EP Weak Robust: P-KAT-V4 (jasa) | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | Semua field valid; kategori=jasa | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Tersimpan; tampil di daftar
TC-EP-05 | TCON-27 | REQ-012 | EP Weak Robust: P-KAT-V5 (toko) | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | Semua field valid; kategori=toko | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Tersimpan; tampil di daftar
TC-EP-06 | TCON-28 | REQ-012 | EP Weak Robust: P-NAMA-I1 | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha kosong; lainnya valid | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Ditolak: 'Nama Usaha dan Kategori wajib diisi.' | Sesuai kode (pesan sudah ada).
TC-EP-07 | TCON-29 | REQ-013 | EP Weak Robust: P-NAMA-I2 | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | nama_usaha 101 karakter; lainnya valid | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Ditolak: pesan batas 100 karakter; tidak tersimpan | TK-09: tanpa validasi panjang -> kemungkinan error fatal.
TC-EP-08 | TCON-30 | REQ-013 | EP Weak Robust: P-KONTAK-I | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | kontak 21 digit; lainnya valid | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Ditolak: pesan batas 20 karakter; tidak tersimpan | TK-09: idem.
TC-EP-09 | TCON-31 | REQ-013 | EP Weak Robust: P-EMAIL-I | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | email 'budi@'; lainnya valid | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Ditolak: pesan format email; tidak tersimpan | TK-09: email tidak divalidasi -> kemungkinan tersimpan.
TC-EP-10 | TCON-27 | REQ-012 | EP Weak Robust: P-KAT-I | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | kategori 'otomotif'; lainnya valid | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Ditolak: kategori tidak valid; tidak tersimpan | TK-09: INSERT enum tidak valid -> kemungkinan error fatal.
TC-EP-11 | TCON-32 | REQ-013 | EP Weak Robust: P-GBR-I1 | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | gambar .gif; lainnya valid | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Ditolak: tipe file tidak diizinkan; tidak tersimpan | TK-02: error upload diabaikan -> kemungkinan tersimpan tanpa gambar.
TC-EP-12 | TCON-32 | REQ-013 | EP Weak Robust: P-GBR-I2 | Aplikasi berjalan; login admin; form Tambah UMKM terbuka. | gambar 2.500.000 byte; lainnya valid | 1. Buka Kelola UMKM > Tambah. 2. Isi field valid kecuali yang diuji. 3. Simpan. 4. Amati pesan & daftar. | Ditolak: ukuran terlalu besar; tidak tersimpan | TK-02: idem.
Ringkasan
Total TC | 76
Lulus | 0
Gagal | 0
Terblokir | 0
Belum dieksekusi | 76

## SHEET: 05_Traceability

Modul 3 - 05_Traceability
Kolom Jumlah TC, Lulus, Gagal, Terblokir, Status dihitung otomatis dari sheet 04. Isi Incident ID manual.
Requirement | Kondisi | Feature Set | Test Condition | Coverage Item | Test Case ID | Jumlah TC | Lulus | Gagal | Terblokir | Status | Incident ID
REQ-001 | TCON-01 | FS-01 Authentication | Login dengan username & password valid | CI-01 Form Login; Sesi admin | TC-FN-01 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-002 | TCON-02 | FS-01 Authentication | Password salah | CI-02 Field Password; Pesan error login | TC-FN-02 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-002 | TCON-03 | FS-01 Authentication | Username tidak terdaftar | CI-03 Field Username | TC-FN-03 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-002 | TCON-04 | FS-01 Authentication | Field kosong dikirim (bypass atribut required) | CI-04 Validasi server pada login | TC-FN-04 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-002 | TCON-05 | FS-01 Authentication | Injeksi SQL pada username | CI-05 Prepared statement login | TC-FN-05 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-003 | TCON-06 | FS-01 Authentication | Akses halaman admin tanpa login | CI-06 auth.php | TC-FN-06 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-003 | TCON-07 | FS-01 Authentication | Buka halaman login saat sudah login | CI-07 Redirect login ke dashboard | TC-FN-07 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-004 | TCON-08 | FS-01 Authentication | Logout menghancurkan sesi | CI-08 logout.php; Sesi admin | TC-FN-08 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-005 | TCON-09 | FS-01 Authentication | Register dengan data valid | CI-09 Form Register | TC-FN-09 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-005 | TCON-10 | FS-01 Authentication | Register dengan username sudah terdaftar | CI-10 Keunikan username | TC-FN-10 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-005 | TCON-11 | FS-01 Authentication | Konfirmasi password tidak sama | CI-11 Field Konfirmasi Password | TC-FN-11 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-005 | TCON-12 | FS-01 Authentication | Password kurang dari 8 karakter | CI-12 Aturan panjang password | TC-FN-12 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-006 | TCON-13 | FS-01 Authentication | Forgot Password dengan email terdaftar | CI-13 Form Forgot Password; Token reset | TC-FN-13 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-006 | TCON-14 | FS-01 Authentication | Forgot Password dengan email tidak terdaftar | CI-14 Pesan netral reset | TC-FN-14 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-006 | TCON-15 | FS-01 Authentication | Token reset kedaluwarsa / dipakai ulang | CI-15 Validitas token | TC-FN-15 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-007 | TCON-16 | FS-02 Dashboard | Statistik dashboard sesuai data | CI-16 Widget total berita/UMKM/fasilitas/pesan baru | TC-FN-16 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-008 | TCON-17 | FS-03 Berita Management | Tambah berita valid | CI-17 Form Berita; Field Judul; Field Konten | TC-FN-17 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-008 | TCON-18 | FS-03 Berita Management | Judul kosong | CI-18 Field Judul | TC-FN-18 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-008 | TCON-19 | FS-03 Berita Management | Konten kosong | CI-19 Field Konten | TC-FN-19 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-008 | TCON-20 | FS-03 Berita Management | Judul duplikat (slug sama) | CI-20 Keunikan slug | TC-FN-20 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-009 | TCON-21 | FS-03 Berita Management | Upload gambar valid | CI-21 Field Gambar; Validasi ekstensi dan ukuran | TC-FN-21 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-009 | TCON-22 | FS-03 Berita Management | Ekstensi gambar tidak diizinkan | CI-22 Validasi ekstensi | TC-FN-22 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-009 | TCON-23 | FS-03 Berita Management | Ukuran gambar 2 MB atau lebih | CI-23 Validasi ukuran gambar | TC-FN-23, TC-BVA-09, TC-BVA-10, TC-BVA-11, TC-BVA-12 | 5 | 0 | 0 | 0 | Belum dieksekusi
REQ-010 | TCON-24 | FS-03 Berita Management | Edit berita dan ganti gambar | CI-24 Mode edit; Penggantian gambar | TC-FN-24 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-010 | TCON-25 | FS-03 Berita Management | Hapus berita (id valid dan tidak valid) | CI-25 berita_hapus.php | TC-FN-25 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-011 | TCON-26 | FS-03 Berita Management | Ubah status draft/published | CI-26 Status berita; Halaman publik | TC-FN-26 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-012 | TCON-27 | FS-04 UMKM Management | Tambah UMKM valid untuk tiap kategori | CI-27 Form UMKM; Field Kategori | TC-FN-27, TC-BVA-13, TC-EP-01, TC-EP-02, TC-EP-03, TC-EP-04, TC-EP-05, TC-EP-10 | 8 | 0 | 0 | 0 | Belum dieksekusi
REQ-012 | TCON-28 | FS-04 UMKM Management | Nama usaha kosong | CI-28 Field Nama Usaha | TC-FN-28, TC-EP-06 | 2 | 0 | 0 | 0 | Belum dieksekusi
REQ-013 | TCON-29 | FS-04 UMKM Management | Nama usaha lebih dari 100 karakter | CI-29 Batas panjang nama usaha | TC-FN-29, TC-BVA-01, TC-BVA-02, TC-BVA-03, TC-BVA-04, TC-EP-07 | 6 | 0 | 0 | 0 | Belum dieksekusi
REQ-013 | TCON-30 | FS-04 UMKM Management | Kontak lebih dari 20 karakter | CI-30 Batas panjang kontak | TC-FN-30, TC-BVA-05, TC-BVA-06, TC-BVA-07, TC-BVA-08, TC-EP-08 | 6 | 0 | 0 | 0 | Belum dieksekusi
REQ-013 | TCON-31 | FS-04 UMKM Management | Format email tidak valid | CI-31 Validasi email | TC-FN-31, TC-EP-09 | 2 | 0 | 0 | 0 | Belum dieksekusi
REQ-013 | TCON-32 | FS-04 UMKM Management | Gambar UMKM tidak valid saat simpan | CI-32 Penanganan error upload UMKM | TC-FN-32, TC-EP-11, TC-EP-12 | 3 | 0 | 0 | 0 | Belum dieksekusi
REQ-014 | TCON-33 | FS-04 UMKM Management | Hapus UMKM dan ubah status nonaktif | CI-33 umkm_hapus.php; Status UMKM | TC-FN-33 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-015 | TCON-34 | FS-05 Fasilitas Management | Tambah fasilitas valid | CI-34 Form Fasilitas | TC-FN-34 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-015 | TCON-35 | FS-05 Fasilitas Management | Nama atau kategori kosong | CI-35 Field Nama/Kategori Fasilitas | TC-FN-35 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-015 | TCON-36 | FS-05 Fasilitas Management | Status fasilitas tiga nilai | CI-36 Status Fasilitas | TC-FN-36 | 1 | 0 | 0 | 0 | Belum dieksekusi
REQ-015 | TCON-37 | FS-05 Fasilitas Management | Hapus fasilitas | CI-37 fasilitas_hapus.php | Low | Ada
REQ-016 | TCON-38 | FS-06 Profil Desa Content Mgmt | Tambah pengurus valid dengan foto | CI-38 Form Pengurus; Folder foto pengurus | Medium | Ada
REQ-016 | TCON-39 | FS-06 Profil Desa Content Mgmt | Nama atau jabatan kosong | CI-39 Field Nama/Jabatan Pengurus | Medium | Ada
REQ-016 | TCON-40 | FS-06 Profil Desa Content Mgmt | Urutan tampilan non-angka atau negatif | CI-40 Field Urutan Tampilan | Low | Ada
REQ-016 | TCON-41 | FS-06 Profil Desa Content Mgmt | Hapus pengurus beserta foto | CI-41 pengurus_hapus.php | Medium | Ada
REQ-017 | TCON-42 | FS-06 Profil Desa Content Mgmt | Pencapaian valid dan judul kosong | CI-42 Form Pencapaian | Medium | Ada
REQ-018 | TCON-43 | FS-06 Profil Desa Content Mgmt | Kegiatan rutin valid dan nama kosong | CI-43 Form Kegiatan Rutin | Low | Ada
REQ-019 | TCON-44 | FS-06 Profil Desa Content Mgmt | Keunggulan valid dan judul/deskripsi kosong | CI-44 Form Keunggulan | Low | Ada
REQ-020 | TCON-45 | FS-07 Contact Message Mgmt | Daftar pesan urut terbaru | CI-45 Daftar Pesan Masuk | Medium | Ada
REQ-021 | TCON-46 | FS-07 Contact Message Mgmt | Tandai pesan sudah dibaca | CI-46 Status baca pesan | Medium | Ada
REQ-021 | TCON-47 | FS-07 Contact Message Mgmt | Hapus pesan (id valid dan tidak valid) | CI-47 kontak_hapus.php | Medium | Ada
REQ-022 | TCON-48 | FS-08 Website Settings | Simpan pengaturan teks | CI-48 Form Pengaturan | Medium | Ada
REQ-023 | TCON-49 | FS-08 Website Settings | Upload gambar sejarah/tradisi valid | CI-49 Upload gambar pengaturan | Medium | Ada
REQ-023 | TCON-50 | FS-08 Website Settings | Upload file non-gambar berkedok gambar | CI-50 Validasi tipe file pengaturan | High | Ada
REQ-023 | TCON-51 | FS-08 Website Settings | Ukuran gambar lebih dari 2 MB | CI-51 Validasi ukuran pengaturan | Low | Ada

## SHEET: M4_WhiteBox

Modul 4 - Analisis White-Box Manual: Login Admin (admin/index.php)
Pre-Lab: Statement dan Branch Coverage tanpa menulis kode. Kolom X = test case melewati statement/branch.
Alasan memilih fitur | Logika keputusan inti (3 keputusan, 1 kondisi majemuk), berdampak keamanan tinggi (risiko R-01/R-02), dan ukurannya cukup kecil untuk dianalisis manual.
A. Statement Coverage
ID | Statement / keputusan | WB-01 | WB-02 | WB-03 | WB-04 | WB-05 | WB-06 | Tercakup
S1 | session_start(); | X | X | X | X | X | X | 1
S2 | D1: if (isset($_SESSION['admin_id'])) | X | X | X | X | X | X | 1
S3 | header('Location: dashboard.php'); exit;  (sudah login) |  | X |  |  |  |  | 1
S4 | require_once '../config/database.php'; | X |  | X | X | X | X | 1
S5 | $error_message = ''; | X |  | X | X | X | X | 1
S6 | D2: if ($_SERVER['REQUEST_METHOD'] == 'POST') | X |  | X | X | X | X | 1
S7 | $conn = (new Database())->connect(); |  |  | X | X | X | X | 1
S8 | $username = $_POST['username']; $password = $_POST['password']; |  |  | X | X | X | X | 1
S9 | try { prepare; execute; fetch admin } |  |  | X | X | X | X | 1
S10 | D3: if ($admin && password_verify($password, $admin['password'])) |  |  | X | X | X |  | 1
S11 | set $_SESSION admin_id, admin_username, admin_nama |  |  | X |  |  |  | 1
S12 | header('Location: dashboard.php'); exit;  (login sukses) |  |  | X |  |  |  | 1
S13 | else: $error_message = 'Username atau password ... salah.' |  |  |  | X | X |  | 1
S14 | catch (PDOException): $error_message = 'Terjadi kesalahan pada sistem.' |  |  |  |  |  | X | 1
S15 | Render HTML form login (+ pesan error jika ada) | X |  |  | X | X | X | 1
 | Statement Coverage = tercakup / total |  |  |  |  |  |  | 1
B. Branch Coverage
ID | Cabang | WB-01 | WB-02 | WB-03 | WB-04 | WB-05 | WB-06 | Tercakup
B1 | D1 = True (sudah login) |  | X |  |  |  |  | 1
B2 | D1 = False | X |  | X | X | X | X | 1
B3 | D2 = True (POST) |  |  | X | X | X | X | 1
B4 | D2 = False (GET) | X |  |  |  |  |  | 1
B5 | D3 = True (kredensial benar) |  |  | X |  |  |  | 1
B6 | D3 = False (kredensial salah) |  |  |  | X | X |  | 1
B7 | try selesai tanpa exception |  |  | X | X | X |  | 1
B8 | catch PDOException dijalankan |  |  |  |  |  | X | 1
 | Branch Coverage = tercakup / total |  |  |  |  |  |  | 1
C. Definisi test case white-box
ID | Kondisi / input | Jalur |  |  |  |  | Expected
WB-01 | GET /admin/index.php tanpa sesi | S1,S2,S4,S5,S6,S15 |  |  |  |  | Form login tampil tanpa pesan error
WB-02 | GET /admin/index.php dengan sesi aktif | S1,S2,S3 |  |  |  |  | Redirect ke dashboard.php
WB-03 | POST username dan password benar | S1..S12 |  |  |  |  | Sesi terbentuk; redirect ke dashboard
WB-04 | POST username benar, password salah | S1..S10,S13,S15 |  |  |  |  | Pesan 'Username atau password ... salah.'
WB-05 | POST username tidak ada ($admin=false, password_verify tidak dipanggil) | S1..S10,S13,S15 |  |  |  |  | Pesan yang sama dengan WB-04
WB-06 | POST saat query gagal (mis. tabel admin diganti nama sementara) -> PDOException | S1..S9,S14,S15 |  |  |  |  | Pesan 'Terjadi kesalahan pada sistem.'
WB-07 (temuan) | POST saat MySQL mati: connect() mengembalikan null, $conn->prepare() melempar Error | TK-13 |  |  |  |  | Seharusnya pesan terkendali; diprediksi fatal error (hipotesis)
D. Kompleksitas siklomatik
P | Titik keputusan: D1, D2, D3-kondisi $admin, D3-kondisi password_verify, catch = 5 | 5
V(G) | V(G) = P + 1 = jumlah jalur independen minimum | 6

## SHEET: M4_UnitTest

Modul 4 - Rencana Unit Test (PHPUnit), Test Double, dan Bukti GitHub
Kode login bersifat procedural/tightly coupled, jadi unit test diarahkan ke fungsi helper di config/database.php; login diuji lewat test double setelah refactor kecil (AuthService) atau integration test dengan justifikasi.
A. Unit test (pola Arrange-Act-Assert)
ID | Tujuan | Arrange | Act | Assert | Test double
UT-01 | sanitize_input: trim + escape HTML | Arrange: input '  <b>Hi</b>  ' | Act: sanitize_input(input) | Assert: '&lt;b&gt;Hi&lt;/b&gt;' | -
UT-02 | sanitize_input: hapus backslash | Arrange: input 'a\b' | Act: sanitize_input(input) | Assert: 'ab' | -
UT-03 | generate_slug dasar | Arrange: 'Warga RW 7 Kompak' | Act: generate_slug | Assert: 'warga-rw-7-kompak' | -
UT-04 | generate_slug karakter khusus berurutan | Arrange: 'Hello,  World!!' | Act: generate_slug | Assert: 'hello-world-' (karakterisasi; lihat TK-11) | -
UT-05 | generate_slug memangkas spasi tepi | Arrange: '  Judul Satu  ' | Act: generate_slug | Assert: 'judul-satu' | -
UT-06 | get_excerpt teks lebih pendek dari batas | Arrange: ('Halo warga', 100) | Act: get_excerpt | Assert: 'Halo warga' | -
UT-07 | get_excerpt memotong di spasi terakhir | Arrange: ('one two three four', 10) | Act: get_excerpt | Assert: 'one two...' | -
UT-08 | get_excerpt tanpa spasi | Arrange: ('abcdefghijklmnop', 10) | Act: get_excerpt | Assert: 'abcdefghij...' | -
UT-09 | get_excerpt panjang tepat batas | Arrange: ('abcdefghij', 10) | Act: get_excerpt | Assert: 'abcdefghij' | -
UT-10 | format_date input kosong | Arrange: '' | Act: format_date | Assert: '' | -
UT-11 | format_date tanggal valid (bergantung locale) | Arrange: '2025-08-24' | Act: format_date | Assert: hasil memuat '24' dan '2025' (lihat TK-12) | -
UT-12 | Login sukses (AuthService) | Arrange: repo stub mengembalikan admin dengan hash password_hash('rahasia123') | Act: attempt('admin','rahasia123') | Assert: true dan sesi terisi | Stub + Fake session
UT-13 | Login gagal: username tidak ada | Arrange: repo stub mengembalikan null | Act: attempt('x','y') | Assert: false | Stub
UT-14 | Login gagal: password salah | Arrange: repo stub mengembalikan admin | Act: attempt('admin','salah') | Assert: false; sesi kosong | Stub + Fake session
UT-15 | Repo dipanggil sekali dengan username benar | Arrange: repo mock expects once findByUsername('admin') | Act: attempt('admin','x') | Assert: ekspektasi mock terpenuhi | Mock
B. Test double (minimal dua jenis)
Jenis | Dipakai di | Alasan dipilih
Stub | UT-12, 13, 14 | Mengembalikan data admin tetap sehingga hasil login deterministik tanpa MySQL.
Mock | UT-15 | Memverifikasi interaksi: pencarian user dilakukan tepat sekali dengan username yang diberikan.
Fake | UT-12, 14 | Objek sesi in-memory (array) menggantikan $_SESSION agar mudah diperiksa.
Dummy (opsional) | UT-12 | Argumen logger/PDO yang wajib ada tetapi tidak dipakai.
C. Bukti Git dan GitHub (sesuai rubrik Modul 4)
No | Langkah | Keluaran
1 | Buat branch testing dari main: git checkout -b testing | Branch testing di GitHub
2 | Buat GitHub Issue 'White-box testing: Login admin' dan tautkan ke tugas | URL Issue (dicantumkan di laporan)
3 | Tambahkan folder tests/ + konfigurasi PHPUnit; satu commit bernama 'Unit Testing' | Link commit langsung
4 | Jalankan coverage (Xdebug/PCOV) dan simpan laporan | Tangkapan layar Statement & Branch coverage
5 | Isi White Box Testing Template: analisis manual (sheet ini) + hasil unit test + link commit/Issue | Laporan lengkap

## SHEET: Temuan_Kode

Kandidat Temuan dari Code Review (hipotesis, belum diverifikasi)
Konfirmasi dengan eksekusi sebelum dilaporkan sebagai defect. Jika terkonfirmasi, buat Incident Report dan catat di 06_Indeks_Incident.
ID | Severity | File / lokasi | Deskripsi | Dampak | Cara verifikasi | Terkait | Saran perbaikan | Status verifikasi
TK-01 | Tinggi | buat_admin.php | Skrip pembuat admin dapat diakses publik tanpa autentikasi dan memuat kredensial default di kode. | Siapa pun mengetahui kredensial default; skrip bisa dijalankan ulang sebagai pintu masuk. | Buka /buat_admin.php tanpa login; periksa tabel admin. | C06 | Hapus file dari produksi atau lindungi dengan autentikasi; ganti dengan fitur Register terkontrol. | Belum diverifikasi
TK-02 | Sedang | admin/umkm_form.php | Setelah upload gagal ($error terisi), alur lanjut ke INSERT/UPDATE karena hanya mengecek nama_usaha/kategori; pesan error tertimpa/tidak tampil. | Data tersimpan padahal gambar tidak valid; admin tidak diberi tahu. | Unggah .gif atau file > 2 MB pada form UMKM. | C32 | Cek empty($error) sebelum menyimpan, seperti pada berita_form.php. | Belum diverifikasi
TK-03 | Sedang | admin/berita_form.php | Slug dari judul harus unik (UNIQUE KEY) tetapi INSERT/UPDATE tidak dibungkus try/catch. | Judul duplikat menghasilkan exception tak tertangkap / halaman error teknis. | Tambah dua berita dengan judul sama. | C20 | Tangkap PDOException 23000 dan beri pesan; atau tambahkan sufiks unik pada slug. | Belum diverifikasi
TK-04 | Rendah | berita_form / umkm_form / fasilitas_form | Input tidak di-trim; empty() menganggap '0' kosong dan spasi saja dianggap terisi. | Data berisi spasi saja tersimpan; nilai '0' ditolak. | Isi judul dengan beberapa spasi; isi nama dengan '0'. | C18 | Gunakan trim() dan pembanding === ''. | Belum diverifikasi
TK-05 | Sedang | admin/berita_hapus.php | Tanpa validasi id numerik, hapus via GET, dan file gambar tidak dihapus (berbeda dengan pengurus_hapus.php). | File yatim di assets/images/news; rentan penghapusan lewat tautan (CSRF). | Hapus berita bergambar, cek folder; akses ?id=abc. | C25 | Validasi is_numeric, hapus file, gunakan POST + token CSRF. | Belum diverifikasi
TK-06 | Rendah | admin/index.php | Collation utf8mb4_general_ci membuat pencocokan username tidak peka huruf besar/kecil. | Login berhasil dengan 'ADMIN' untuk akun 'admin'. | Login dengan variasi huruf besar. | C03 | Tetapkan kebijakan di SRS; gunakan collation _bin jika harus peka huruf. | Belum diverifikasi
TK-07 | Tinggi | admin/pengaturan.php | Validasi tipe hanya memakai $_FILES['type'] (kiriman klien); ekstensi tidak di-whitelist. | File .php berkedok image/png dapat tersimpan di assets/images/about/ (risiko eksekusi kode). | Unggah shell.php dengan Content-Type image/png (Burp/DevTools). | C50 | Whitelist ekstensi, cek getimagesize/finfo, ganti nama, larang eksekusi PHP di folder upload. | Belum diverifikasi
TK-08 | Sedang | admin/pengaturan.php | Seluruh kunci $_POST dipakai sebagai nama_setting pada UPDATE konfigurasi. | POST termanipulasi dapat mengubah konfigurasi apa pun. | Tambah field tersembunyi dengan nama setting lain. | C48 | Whitelist nama setting yang diperbolehkan. | Belum diverifikasi
TK-09 | Sedang | admin/umkm_form.php | Tidak ada validasi panjang, format email, dan nilai enum kategori; INSERT tanpa try/catch. | Mode strict MySQL memicu exception tak tertangkap; email tidak valid tersimpan. | Jalankan TC-BVA/EP terkait batas panjang dan email. | C29-C31 | Validasi di server dan tangkap PDOException. | Belum diverifikasi
TK-10 | Sedang | admin/pengurus_form.php | Upload ke ../assets/images/leaders/ tetapi folder tidak ada di repositori. | Upload foto pengurus gagal: 'Gagal memindahkan file foto.' | Tambah pengurus dengan foto pada instalasi baru. | C38 | Tambahkan folder (dengan .gitkeep) atau mkdir otomatis. | Belum diverifikasi
TK-11 | Rendah | config/database.php generate_slug() | Hasil dapat berakhiran '-' (mis. 'hello-world-') dan karakter non-ASCII menjadi '-'. | Slug kurang rapi; judul beraksen kehilangan karakter. | Unit test UT-04. | UT-04 | trim($slug,'-') dan transliterasi. | Belum diverifikasi
TK-12 | Rendah | config/database.php format_date() | strftime() deprecated sejak PHP 8.1 dan bergantung locale server. | Nama bulan bisa berbahasa Inggris; muncul notice deprecated. | Unit test UT-11 pada PHP 8.1+. | UT-11 | Gunakan IntlDateFormatter atau DateTime + peta bulan. | Belum diverifikasi
TK-13 | Sedang | admin/index.php + Database::connect() | Jika koneksi gagal, connect() hanya echo dan mengembalikan null; $conn->prepare() melempar Error yang tidak ditangkap (catch hanya PDOException). | Halaman login crash saat database mati. | Matikan MySQL lalu kirim form login. | WB-07 | Lempar exception dari connect() dan tangkap Throwable. | Belum diverifikasi
TK-14 | Sedang | kontak_masuk.php, *_hapus.php | Ubah status dan hapus data melalui GET tanpa token CSRF. | Tautan berbahaya dapat menghapus/mengubah data saat admin login. | Buka URL hapus dari halaman lain saat sesi aktif. | C46-C47, C25 | Gunakan POST + token CSRF dan konfirmasi. | Belum diverifikasi
TK-15 | Rendah | berita_form / umkm_form (mode edit) | Id yang tidak ada menghasilkan fetch() false lalu akses array pada false. | Warning PHP dan form kosong. | Buka berita_form.php?id=99999. | C24 | Redirect/404 bila data tidak ditemukan. | Belum diverifikasi
TK-16 | Sedang | config/database.sql | Dump hanya memuat 4 tabel (admin, berita, fasilitas, umkm); tabel konfigurasi, kontak_masuk, pengurus, pencapaian, kegiatan_rutin, keunggulan tidak ada. | Lingkungan uji tidak dapat direplikasi; banyak TC Terblokir. | Impor database.sql di DB kosong lalu buka tiap menu admin. | Lingkungan | Ekspor ulang skema lengkap + seed uji. | Belum diverifikasi
TK-17 | Sedang | process/contact.php vs kontak.php | process/contact.php menyimpan ke tabel 'kontak' sedangkan kontak.php dan halaman admin memakai 'kontak_masuk'. | Pesan lewat endpoint AJAX tidak muncul di Pesan Masuk (perlu verifikasi pemakaian endpoint). | Kirim pesan dari semua jalur, cek Pesan Masuk. | C45 | Satukan nama tabel. | Belum diverifikasi
TK-18 | Sedang | admin/index.php | Tidak ada pembatasan percobaan login (rate limit/lockout) dan tidak ada regenerasi id sesi setelah login. | Rentan brute force dan session fixation. | Coba 20 login gagal berturut-turut. | C04 | Rate limit, session_regenerate_id(true). | Belum diverifikasi
