# Website Profil & Tata Kelola Komunitas RW 07 Temas

Sistem Informasi Company Profile dan Tata Kelola Komunitas RW 07 Kelurahan Temas, Kota Batu. Dibangun menggunakan PHP Native dengan PDO (PHP Data Objects) dan basis data MySQL/MariaDB.

---

## 1. Prasyarat Sistem

Sebelum menjalankan aplikasi, pastikan lingkungan sistem Anda memenuhi spesifikasi berikut:
* **PHP:** Versi 8.1 atau lebih tinggi (disarankan PHP 8.2+)
* **Ekstensi PHP Wajib:** `pdo_mysql`, `mbstring`, `fileinfo`, `gd`, `openssl`
* **Web Server:** Apache (via XAMPP, Laragon, atau LAMP stack)
* **Database Server:** MySQL 5.7+ / MySQL 8.0+ atau MariaDB 10.3+

---

## 2. Panduan Instalasi (XAMPP / Laragon)

1. **Penempatan Repositori:**
   Tempatkan folder proyek ke dalam direktori root web server Anda:
   * **XAMPP:** `C:\xampp\htdocs\website-desa-company-profile\`
   * **Laragon:** `C:\laragon\www\website-desa-company-profile\`

2. **Jalankan Layanan:**
   Buka Control Panel XAMPP atau Laragon, lalu jalankan layanan **Apache** dan **MySQL**.

3. **Konfigurasi Database:**
   Pengaturan koneksi default berada pada file [`config/database.php`](config/database.php):
   * Host: `localhost`
   * Database: `rw7_temas`
   * Username: `root`
   * Password: ` ` *(kosong secara default di XAMPP/Laragon)*

---

## 3. Impor Database

### A. Instalasi Baru / Replikasi Lingkungan Uji (Bersih)
Gunakan file [`config/database.sql`](config/database.sql) yang berisi skema lengkap (12 tabel) beserta data seed pengujian awal:

* **Melalui CLI:**
  ```bash
  mysql -u root -p < config/database.sql
  ```
  *(Tekan Enter jika tidak menggunakan password).*

* **Melalui phpMyAdmin:**
  1. Buka browser dan akses `http://localhost/phpmyadmin/`.
  2. Buka tab **Import**.
  3. Pilih file `config/database.sql` lalu klik **Import**.

### B. Migrasi Database Lama (Tanpa Menghapus Data)
Jika sudah memiliki database `rw7_temas` versi lama (yang hanya memuat 4 tabel), jalankan skrip migrasi [`config/database_fix.sql`](config/database_fix.sql):
```bash
mysql -u root -p rw7_temas < config/database_fix.sql
```

---

## 4. Akun Uji Administrator

Gunakan kredensial berikut untuk masuk ke panel kendali admin:
* **URL Login:** `http://localhost/website-desa-company-profile/admin/`
* **Username:** `admin`
* **Password:** `admin123`
* **Email:** `admin@temas.desa.id`
* **Nama Lengkap:** `Administrator Web`

---

## 5. Keamanan Direktori Unggahan Media

Folder unggahan media terletak pada `assets/images/`:
* `assets/images/about/` : Gambar sejarah & tradisi
* `assets/images/news/` : Gambar artikel berita
* `assets/images/umkm/` : Gambar produk UMKM warga
* `assets/images/leaders/` : Foto pengurus RW

Setiap folder unggahan di atas dilindungi oleh berkas `.htaccess` yang secara ketat melarang eksekusi skrip PHP secara langsung demi mitigasi celah keamanan (R-03, TK-07). Kode formulir juga secara otomatis membuat direktori tujuan (`mkdir` dengan izin `0755`) apabila folder belum tersedia (TK-10).

---

## 6. Cara Menjalankan Aplikasi & Pengujian

### A. Menjalankan Aplikasi
* **Melalui Apache (XAMPP/Laragon):**
  * Halaman Publik: `http://localhost/website-desa-company-profile/`
  * Panel Admin: `http://localhost/website-desa-company-profile/admin/`
* **Melalui PHP Built-in Server (CLI):**
  ```bash
  php -S localhost:8000
  ```
  Lalu akses `http://localhost:8000` di peramban.

### B. Validasi Sintaks Kode (Linting)
Jalankan perintah berikut untuk memeriksa seluruh berkas PHP:
```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

### C. Pengujian Unit & Otomasi (PHPUnit & Coverage)
* **Menjalankan Seluruh Unit Test:**
  ```bash
  vendor/bin/phpunit
  ```
  Atau dengan tampilan rinci per test case:
  ```bash
  vendor/bin/phpunit --testdox
  ```

* **Menjalankan Code Coverage (Xdebug / PCOV):**
  Pastikan ekstensi Xdebug atau PCOV telah terpasang pada instalasi PHP Anda.
  
  1. **Menggunakan Xdebug:**
     ```bash
     php -d xdebug.mode=coverage vendor/bin/phpunit --coverage-text
     ```
     Untuk menghasilkan laporan grafis HTML:
     ```bash
     php -d xdebug.mode=coverage vendor/bin/phpunit --coverage-html coverage/
     ```
  
  2. **Menggunakan PCOV:**
     ```bash
     php -d pcov.enabled=1 vendor/bin/phpunit --coverage-html coverage/
     ```
  
  *Catatan: Direktori `coverage/` secara otomatis diabaikan oleh git (`.gitignore`) agar tidak membebani repositori.*

* **E2E Testing (Cypress):** Skenario otomatis pengujian fungsional login dan manajemen berita.
