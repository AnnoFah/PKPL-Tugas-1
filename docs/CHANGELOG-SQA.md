# CHANGELOG-SQA: Dokumentasi Pelacakan & Sinkronisasi SQA

Dokumen ini mencatat seluruh pemetaan perbaikan defect (*Temuan Kode*), pemenuhan spesifikasi kebutuhan (*SRS*), spesifikasi desain pengujian (*TDS/TCON*), *Unit Testing* (PHPUnit), dan penanganan risiko (*Risk Register*) pada proyek Website Profil Desa RW 07 Temas.

---

## 1. Tabel Temuan Kode (TK-01 s.d. TK-18)

| ID | Tingkat Keparahan | Deskripsi Singkat | Status | File Implementasi Terkait | Commit |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TK-01** | Tinggi | Hapus skrip buat_admin.php dari web root; sediakan CLI tools tanpa hardcode | Selesai | `buat_admin.php` (dihapus), `scripts/buat_admin_cli.php` | `9061127` |
| **TK-02** | Sedang | Perbaiki error handling upload UMKM agar simpan hanya jika error kosong | Selesai | `admin/umkm_form.php` | `9061127`, `109ab40` |
| **TK-03** | Sedang | Tangani duplikasi slug berita (SQLSTATE 23000) dengan pesan ramah | Selesai | `admin/berita_form.php` | `9061127` |
| **TK-04** | Rendah | Normalisasi trim() dan pembanding `=== ''` pada seluruh formulir | Selesai | `admin/*.php` (seluruh form) | `9061127` |
| **TK-05** | Sedang | Validasi id integer dan pembersihan berkas gambar pada berita_hapus.php | Selesai | `admin/berita_hapus.php`, `admin/berita.php` | `9061127` |
| **TK-06** | Rendah | Kebijakan normalisasi username lowercase dan case-insensitive | Selesai | `admin/index.php`, `admin/register.php`, `config/app.php` | `75fd009`, `9061127` |
| **TK-07** | Tinggi | Validasi MIME riil via finfo & whitelist ekstensi gambar pengaturan | Selesai | `admin/pengaturan.php` | `9061127` |
| **TK-08** | Sedang | Whitelist kunci pengaturan yang diizinkan untuk diperbarui | Selesai | `admin/pengaturan.php` | `9061127` |
| **TK-09** | Sedang | Validasi panjang field, format email, dan enum kategori pada Form UMKM | Selesai | `admin/umkm_form.php`, `config/validation.php` | `9061127`, `109ab40` |
| **TK-10** | Sedang | Sediakan direktori leaders dan pastikan auto-mkdir saat unggah foto | Selesai | `assets/images/leaders/.gitkeep`, `admin/pengurus_form.php` | `6c40b83`, `9061127` |
| **TK-11** | Rendah | Perbaiki generate_slug() untuk transliterasi aksen dan trim '-' tepi | Selesai | `config/database.php` | `9061127` |
| **TK-12** | Rendah | Ganti strftime dengan DateTime dan peta bulan Bahasa Indonesia | Selesai | `config/database.php` | `9061127` |
| **TK-13** | Sedang | Database::connect() melempar exception; tangkap Throwable secara aman | Selesai | `config/database.php`, `admin/index.php` | `9061127`, `ea77728` |
| **TK-14** | Sedang | Amankan seluruh aksi hapus dan status menggunakan metode POST + CSRF | Selesai | `config/security.php`, seluruh tabel & tombol admin | `9061127` |
| **TK-15** | Rendah | Tangani ID tidak ditemukan pada mode edit dengan redirect dan pesan | Selesai | `admin/*_form.php` (seluruh form) | `9061127` |
| **TK-16** | Sedang | Lengkapi skema basis data penuh 12 tabel dan data seed pengujian | Selesai | `config/database.sql`, `config/database_fix.sql` | `6c40b83`, `75fd009` |
| **TK-17** | Sedang | Satukan tabel pesan kontak ke tabel `kontak_masuk` | Selesai | `process/contact.php`, `kontak.php` | `9061127` |
| **TK-18** | Sedang | Terapkan rate limiting login (login_attempts) & session_regenerate_id | Selesai | `config/app.php`, `src/Auth/`, `admin/index.php` | `9061127`, `ea77728` |

---

## 2. Tabel Spesifikasi Kebutuhan Sistem (REQ-001 s.d. REQ-023)

| REQ ID | Feature Set | Pernyataan Requirement | Status | File Implementasi Terkait |
| :--- | :--- | :--- | :--- | :--- |
| **REQ-001** | FS-01 Authentication | Login admin dengan kredensial valid mengarahkan ke dashboard | Terpenuhi | `admin/index.php`, `src/Auth/AuthService.php` |
| **REQ-002** | FS-01 Authentication | Penolakan kredensial tidak valid dengan pesan aman terstandar | Terpenuhi | `admin/index.php`, `src/Auth/AuthService.php` |
| **REQ-003** | FS-01 Authentication | Pengalihan pengguna tanpa sesi aktif saat mengakses admin | Terpenuhi | `admin/auth.php` |
| **REQ-004** | FS-01 Authentication | Logout admin dan penghancuran sesi pengguna secara aman | Terpenuhi | `admin/logout.php` |
| **REQ-005** | FS-01 Authentication | Pendaftaran akun admin (Register) dengan username unik & sandi $\ge 8$ char | Terpenuhi | `admin/register.php`, `config/validation.php` |
| **REQ-006** | FS-01 Authentication | Lupa sandi & Reset Password via token acak aman (30 menit) | Terpenuhi | `admin/lupa_password.php`, `admin/reset_password.php` |
| **REQ-007** | FS-02 Dashboard | Penampilan total berita, UMKM, fasilitas, dan pesan belum dibaca | Terpenuhi | `admin/dashboard.php` |
| **REQ-008** | FS-03 Berita Management | Penambahan berita (judul, konten wajib, slug unik otomatis) | Terpenuhi | `admin/berita_form.php` |
| **REQ-009** | FS-03 Berita Management | Pembatasan unggahan gambar berita (JPG/JPEG/PNG $< 2.000.000$ byte) | Terpenuhi | `admin/berita_form.php` |
| **REQ-010** | FS-03 Berita Management | Admin dapat memperbarui (edit) dan menghapus berita | Terpenuhi | `admin/berita_form.php`, `admin/berita_hapus.php` |
| **REQ-011** | FS-03 Berita Management | Status berita draft/published; hanya published tampil di publik | Terpenuhi | `admin/berita.php`, `berita.php`, `index.php` |
| **REQ-012** | FS-04 UMKM Management | Tambah/edit UMKM: nama & kategori wajib (kuliner, kerajinan, hiburan, jasa, toko) | Terpenuhi | `admin/umkm_form.php`, `config/validation.php` |
| **REQ-013** | FS-04 UMKM Management | Validasi nama $\le 100$ char, kontak $\le 20$ char, format email, gambar valid | Terpenuhi | `admin/umkm_form.php`, `config/validation.php` |
| **REQ-014** | FS-04 UMKM Management | Hapus UMKM dan status aktif/nonaktif; hanya aktif tampil di publik | Terpenuhi | `admin/umkm_hapus.php`, `admin/umkm.php`, `umkm.php` |
| **REQ-015** | FS-05 Fasilitas Management | CRUD fasilitas; nama/kategori wajib; status: aktif, tidak aktif, perbaikan | Terpenuhi | `admin/fasilitas_form.php`, `admin/fasilitas_hapus.php` |
| **REQ-016** | FS-06 Profil Desa Content | CRUD pengurus: nama/jabatan wajib, urutan integer non-negatif, foto valid | Terpenuhi | `admin/pengurus_form.php`, `admin/pengurus_hapus.php` |
| **REQ-017** | FS-06 Profil Desa Content | CRUD pencapaian: judul wajib, tahun dan urutan integer non-negatif | Terpenuhi | `admin/pencapaian_form.php`, `admin/pencapaian_hapus.php` |
| **REQ-018** | FS-06 Profil Desa Content | CRUD kegiatan rutin: nama kegiatan wajib diisi | Terpenuhi | `admin/kegiatan_rutin_form.php`, `admin/kegiatan_rutin_hapus.php` |
| **REQ-019** | FS-06 Profil Desa Content | CRUD keunggulan komunitas: judul dan deskripsi wajib diisi | Terpenuhi | `admin/keunggulan_form.php`, `admin/keunggulan_hapus.php` |
| **REQ-020** | FS-07 Contact Message | Daftar pesan masuk diurutkan kronologis dari yang terbaru | Terpenuhi | `admin/kontak_masuk.php` |
| **REQ-021** | FS-07 Contact Message | Admin dapat menandai pesan dibaca dan menghapus pesan | Terpenuhi | `admin/kontak_masuk.php`, `admin/kontak_hapus.php` |
| **REQ-022** | FS-08 Website Settings | Pengaturan teks identitas dan kontak website | Terpenuhi | `admin/pengaturan.php`, `kontak.php` |
| **REQ-023** | FS-08 Website Settings | Unggah gambar sejarah & tradisi (JPG/PNG/GIF $\le 2$ MB) | Terpenuhi | `admin/pengaturan.php`, `tentang.php` |

---

## 3. Tabel Kondisi Pengujian (TCON-01 s.d. TCON-51)

| TCON ID | Feature Set | Deskripsi Kondisi Uji | Priority | Cara Verifikasi Singkat |
| :--- | :--- | :--- | :--- | :--- |
| **TCON-01** | FS-01 Authentication | Login dengan username & password valid | High | Kirim form POST kredensial `admin`/`admin123`, pastikan sesi aktif & redirect dashboard |
| **TCON-02** | FS-01 Authentication | Login dengan password salah | High | Kirim POST password salah, pastikan muncul pesan generik tanpa sesi |
| **TCON-03** | FS-01 Authentication | Login dengan username tidak terdaftar | High | Kirim POST username acak, pastikan ditolak dengan pesan yang sama |
| **TCON-04** | FS-01 Authentication | Input login kosong (bypass HTML required) | Medium | Kirim POST username/password string kosong/spasi, pastikan ditolak di server |
| **TCON-05** | FS-01 Authentication | Injeksi SQL pada form login | High | Kirim `' OR '1'='1`, pastikan parameter bound via prepared statement aman |
| **TCON-06** | FS-01 Authentication | Akses halaman admin tanpa autentikasi | High | Buka URL `admin/dashboard.php` langsung, pastikan dialihkan ke `admin/index.php` |
| **TCON-07** | FS-01 Authentication | Buka halaman login saat sudah login | Low | Buka `admin/index.php` dengan sesi aktif, pastikan dialihkan ke dashboard |
| **TCON-08** | FS-01 Authentication | Logout administrator | High | Akses `admin/logout.php`, pastikan sesi dihancurkan dan diarahkan ke login |
| **TCON-09** | FS-01 Authentication | Register admin dengan data valid | High | Kirim data valid pada `admin/register.php`, pastikan akun tersimpan dan dapat login |
| **TCON-10** | FS-01 Authentication | Register dengan username duplikat | High | Kirim username yang sudah ada, pastikan muncul pesan 'Username sudah dipakai.' |
| **TCON-11** | FS-01 Authentication | Konfirmasi password tidak sama saat register | Medium | Kirim konfirmasi berbeda, pastikan muncul pesan 'Konfirmasi password tidak cocok.' |
| **TCON-12** | FS-01 Authentication | Password kurang dari 8 karakter saat register | Medium | Kirim password 7 karakter, pastikan muncul pesan 'Password minimal 8 karakter.' |
| **TCON-13** | FS-01 Authentication | Lupa password dengan email terdaftar | High | Masukkan email terdaftar di `lupa_password.php`, pastikan token hash tersimpan di DB |
| **TCON-14** | FS-01 Authentication | Lupa password dengan email tidak terdaftar | Medium | Masukkan email tak terdaftar, pastikan pesan netral identik ditampilkan |
| **TCON-15** | FS-01 Authentication | Token reset tidak valid, kedaluwarsa, atau terpakai | High | Akses token basi/palsu di `reset_password.php`, pastikan ditolak & tampil link ajukan baru |
| **TCON-16** | FS-02 Dashboard | Statistik widget sesuai data riil DB | Medium | Bandingkan angka pada kartu dashboard dengan `COUNT(*)` tabel berita, umkm, fasilitas, pesan |
| **TCON-17** | FS-03 Berita Management | Tambah berita dengan data valid | High | Kirim judul, konten, kategori valid; pastikan record tersimpan dan slug terbuat |
| **TCON-18** | FS-03 Berita Management | Tambah berita dengan judul kosong | Medium | Kirim judul kosong; pastikan muncul pesan 'Judul dan Konten wajib diisi.' |
| **TCON-19** | FS-03 Berita Management | Tambah berita dengan konten kosong | Medium | Kirim konten kosong; pastikan muncul pesan 'Judul dan Konten wajib diisi.' |
| **TCON-20** | FS-03 Berita Management | Tambah berita dengan judul duplikat | High | Kirim judul identik dengan berita lama; pastikan ditolak terkendali (bukan fatal error) |
| **TCON-21** | FS-03 Berita Management | Upload gambar berita valid (JPG $\le 2$ MB) | Medium | Unggah file JPG valid; pastikan file tersimpan di `assets/images/news/` dan tampil |
| **TCON-22** | FS-03 Berita Management | Upload gambar berita ekstensi tidak diizinkan | High | Unggah file `.gif`, `.pdf`, atau `.php`; pastikan ditolak dengan pesan tipe tidak diizinkan |
| **TCON-23** | FS-03 Berita Management | Upload gambar berita ukuran $\ge 2$ MB | Medium | Unggah gambar $>2$ MB; pastikan ditolak dengan pesan 'Ukuran file terlalu besar. Maksimal 2MB.' |
| **TCON-24** | FS-03 Berita Management | Edit berita dan ganti gambar | Medium | Unggah gambar baru saat edit; pastikan berkas gambar lama terhapus dari disk |
| **TCON-25** | FS-03 Berita Management | Hapus berita (id valid dan invalid) | High | Kirim POST CSRF hapus; pastikan baris DB & berkas fisik terhapus; id invalid redirect aman |
| **TCON-26** | FS-03 Berita Management | Ubah status berita draft/published | Medium | Ubah ke draft; pastikan hilang dari halaman publik `berita.php` dan `index.php` |
| **TCON-27** | FS-04 UMKM Management | Tambah UMKM valid untuk tiap kategori | High | Uji tambah kategori kuliner, kerajinan, hiburan, jasa, toko; pastikan tersimpan |
| **TCON-28** | FS-04 UMKM Management | Form UMKM dengan nama usaha kosong | High | Kirim nama usaha kosong; pastikan ditolak: 'Nama Usaha dan Kategori wajib diisi.' |
| **TCON-29** | FS-04 UMKM Management | Form UMKM dengan nama $> 100$ karakter | Medium | Kirim nama 101 char; pastikan ditolak: 'Nama Usaha maksimal 100 karakter.' |
| **TCON-30** | FS-04 UMKM Management | Form UMKM dengan kontak $> 20$ karakter | Medium | Kirim kontak 21 digit; pastikan ditolak: 'Kontak maksimal 20 karakter.' |
| **TCON-31** | FS-04 UMKM Management | Form UMKM dengan format email salah | Medium | Kirim email `budi@`; pastikan ditolak: 'Format email tidak valid.' |
| **TCON-32** | FS-04 UMKM Management | Form UMKM dengan gambar tidak valid | High | Unggah file `.gif` atau $>2$ MB; pastikan error tampil dan data TIDAK tersimpan |
| **TCON-33** | FS-04 UMKM Management | Hapus UMKM dan ubah status nonaktif | Medium | Hapus via POST CSRF; pastikan nonaktif tidak tampil di publik dan file lama bersih |
| **TCON-34** | FS-05 Fasilitas Management | Tambah fasilitas dengan data valid | Medium | Kirim nama & kategori valid; pastikan tersimpan dan tampil di tabel admin |
| **TCON-35** | FS-05 Fasilitas Management | Tambah fasilitas dengan nama/kategori kosong | Medium | Kosongkan nama/kategori; pastikan muncul 'Nama Fasilitas dan Kategori wajib diisi.' |
| **TCON-36** | FS-05 Fasilitas Management | Simpan fasilitas dengan status tiga nilai | Medium | Uji status 'aktif', 'tidak aktif', 'perbaikan'; pastikan tersimpan dan badge sesuai |
| **TCON-37** | FS-05 Fasilitas Management | Hapus fasilitas via POST CSRF | Low | Kirim POST CSRF hapus; pastikan baris terhapus dari tabel fasilitas |
| **TCON-38** | FS-06 Profil Desa Content | Tambah pengurus valid dengan foto | Medium | Unggah foto pengurus; pastikan tersimpan di `assets/images/leaders/` dan tampil |
| **TCON-39** | FS-06 Profil Desa Content | Form pengurus dengan nama/jabatan kosong | Medium | Kosongkan nama/jabatan; pastikan muncul 'Nama dan Jabatan wajib diisi.' |
| **TCON-40** | FS-06 Profil Desa Content | Urutan pengurus non-angka atau negatif | Low | Masukkan 'abc' atau -5; pastikan ditolak: 'Urutan tampilan harus berupa bilangan bulat tidak negatif.' |
| **TCON-41** | FS-06 Profil Desa Content | Hapus pengurus berfoto | Medium | Hapus pengurus via POST CSRF; pastikan record & berkas foto di leaders ikut terhapus |
| **TCON-42** | FS-06 Profil Desa Content | Form pencapaian valid dan judul kosong | Medium | Uji judul valid vs judul kosong; pastikan kosong ditolak 'Judul Pencapaian wajib diisi.' |
| **TCON-43** | FS-06 Profil Desa Content | Form kegiatan rutin valid dan nama kosong | Low | Uji nama valid vs kosong; pastikan kosong ditolak 'Nama Kegiatan wajib diisi.' |
| **TCON-44** | FS-06 Profil Desa Content | Form keunggulan valid dan input kosong | Low | Uji judul/deskripsi kosong; pastikan ditolak 'Judul dan Deskripsi wajib diisi.' |
| **TCON-45** | FS-07 Contact Message | Daftar pesan masuk terurut terbaru | Medium | Kirim dua pesan via `kontak.php`; pastikan pesan terbaru berada di urutan teratas |
| **TCON-46** | FS-07 Contact Message | Tandai pesan kontak sebagai sudah dibaca | Medium | Klik 'Tandai Sudah Dibaca' (POST CSRF); pastikan badge baru berubah & badge dashboard berkurang |
| **TCON-47** | FS-07 Contact Message | Hapus pesan masuk (id valid dan invalid) | Medium | Hapus pesan via POST CSRF; pastikan pesan terhapus dan id invalid dialihkan aman |
| **TCON-48** | FS-08 Website Settings | Simpan pengaturan teks website | Medium | Ubah nomor telepon RW di pengaturan; pastikan perubahan tampil di halaman `kontak.php` |
| **TCON-49** | FS-08 Website Settings | Upload gambar sejarah/tradisi valid | Medium | Unggah PNG valid $\le 2$ MB; pastikan file tersimpan di `assets/images/about/` |
| **TCON-50** | FS-08 Website Settings | Upload shell.php berkedok gambar | High | Unggah file PHP dengan ekstensi/mime palsu; pastikan ditolak via whitelist & finfo |
| **TCON-51** | FS-08 Website Settings | Upload gambar pengaturan $> 2$ MB | Low | Unggah berkas $> 2$ MB; pastikan ditolak dengan pesan ukuran terlalu besar |

---

## 4. Tabel Rencana & Implementasi Unit Test (UT-01 s.d. UT-15)

| ID | Nama / Target Pengujian | Pola Uji (AAA) & Target Fungsi | Jenis Test Double | File Implementasi Test |
| :--- | :--- | :--- | :--- | :--- |
| **UT-01** | Sanitize Input: Trim & Escape HTML | Memverifikasi pembersihan spasi tepi dan karakter HTML khusus | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-02** | Sanitize Input: Strip Backslashes | Memverifikasi penghapusan backslash pada string masukan | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-03** | Generate Slug Dasar | Menghasilkan slug huruf kecil dengan tanda hubung pemisah | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-04** | Generate Slug Karakter Khusus | Menghasilkan slug 'hello-world' bebas tanda hubung di tepi (TK-11) | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-05** | Generate Slug Trim Tepi | Memastikan spasi tepi dipangkas sebelum pembentukan slug | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-06** | Excerpt Sifat Teks Pendek | Mengembalikan teks utuh jika panjangnya di bawah ambang batas | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-07** | Excerpt Potong di Spasi Terakhir | Memotong teks tepat pada batas kata terakhir agar rapi | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-08** | Excerpt Tanpa Spasi | Memotong teks panjang tanpa spasi tepat pada batas limit | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-09** | Excerpt Panjang Tepat Batas | Mengembalikan teks utuh tanpa elipsis bila panjang tepat batas | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-10** | Format Date Input Kosong | Mengembalikan string kosong jika masukan tanggal kosong | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-11** | Format Date Bahasa Indonesia | Mengembalikan format '24 Agustus 2025' independen locale (TK-12) | Tanpa test double | `tests/Unit/HelperTest.php` |
| **UT-12** | AuthService: Login Sukses | Kredensial cocok; sesi terisi data admin dan teregenerasi | Stub Repo + Fake Session | `tests/Unit/AuthServiceTest.php` |
| **UT-13** | AuthService: Username Tak Ditemukan | Mengembalikan false jika username tidak terdaftar di database | Stub Repository | `tests/Unit/AuthServiceTest.php` |
| **UT-14** | AuthService: Password Salah | Mengembalikan false dan sesi tetap kosong jika sandi salah | Stub Repo + Fake Session | `tests/Unit/AuthServiceTest.php` |
| **UT-15** | AuthService: Interaksi Repository | Memverifikasi findByUsername('admin') dipanggil tepat satu kali | Mock Repository | `tests/Unit/AuthServiceTest.php` |

---

## 5. Tabel Analisis & Mitigasi Risiko (R-01 s.d. R-09)

| Risk ID | Deskripsi Risiko | Level | Tindakan Mitigasi yang Diterapkan | File Terkait / Bukti |
| :--- | :--- | :--- | :--- | :--- |
| **R-01** | Akses admin tak sah karena buat_admin.php publik dan kredensial default | High | Hapus `buat_admin.php` dari web root; ganti CLI tool `scripts/buat_admin_cli.php` | `scripts/buat_admin_cli.php`, Commit `9061127` |
| **R-02** | Serangan brute force pada halaman login tanpa pembatasan frekuensi | High | Terapkan rate limit 5x gagal per 15 menit via tabel `login_attempts` & session regenerate | `src/Auth/AuthService.php`, `config/app.php` |
| **R-03** | Eksekusi file berbahaya akibat upload tanpa validasi tipe konten riil | High | Whitelist ekstensi, verifikasi MIME riil via `finfo`, batas 2MB, dan `.htaccess` anti-eksekusi | `admin/pengaturan.php`, `admin/berita_form.php` |
| **R-04** | Kehilangan data akibat eksekusi aksi hapus via metode GET tanpa CSRF | Medium | Ubah semua aksi hapus dan status menjadi POST dengan proteksi token CSRF | `config/security.php`, seluruh view admin |
| **R-05** | Kesalahan sistem fatal akibat exception basis data tak tertangkap | Medium | Tangkap `PDOException` (SQLSTATE 23000) dan bungkus operasi DB dalam `try/catch` | `admin/berita_form.php`, `admin/umkm_form.php` |
| **R-06** | Ketidaklengkapan fitur utama sistem (Register & Lupa Sandi belum ada) | High | Implementasi penuh `admin/register.php`, `lupa_password.php`, dan `reset_password.php` | `admin/register.php`, Commit `75fd009` |
| **R-07** | Kode prosedural dan tightly-coupled menyulitkan pembuatan unit testing | Medium | Refactor modul login menjadi arsitektur berlapis: `AuthService`, Repository, Session | `src/Auth/`, `tests/Unit/AuthServiceTest.php` |
| **R-08** | Inkonsistensi lingkungan uji karena skema basis data lama tidak lengkap | Medium | Rekonstruksi skema 12 tabel lengkap pada `config/database.sql` dan `database_fix.sql` | `config/database.sql`, Commit `6c40b83` |
| **R-09** | Celah Cross-Site Scripting (XSS) tersimpan pada halaman antarmuka publik | Medium | Terapkan pembersihan output dengan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` | `berita.php`, `umkm.php`, `sarana.php`, `tentang.php` |

---

## 6. Tidak Dikerjakan / Butuh Keputusan Manusia

1. **Pengisian Kolom Status Aktual & Evidence pada Spreadsheet Excel (`docs/SQA_EXCEL_EXPORT.xlsx`):**
   * *Alasan:* Sesuai instruksi mutlak pada aturan kerja dan LARANGAN, file Excel asli tidak boleh dimodifikasi melalui skrip otomatis agar integritas dokumen template pengujian akademik tetap terjaga. Kolom berwarna kuning (Hasil Aktual, Status Lulus/Gagal, dan Tautan Bukti) diisi secara manual oleh pemilik repositori atau evaluator resmi.
2. **Pengujian E2E Menggunakan Cypress (Poin 7.7):**
   * *Alasan:* Berstatus opsional dan secara eksplisit dikecualikan pada sesi ini sesuai instruksi pengguna ("poin 7.1 sampai 7.5 saja, jangan kerjakan 7.6 dan 7.7").
3. **Konfigurasi Server SMTP Riil untuk Pengiriman Email Reset Sandi:**
   * *Alasan:* Secara default sistem menggunakan driver `MAIL_DRIVER = 'log'` yang mencatat token ke `storage/mail.log` demi kelancaran pengujian otomatis dan lokal tanpa memerlukan kredensial server mail eksternal. Pengalihan ke server SMTP produksi diserahkan kepada administrator server hosting.
