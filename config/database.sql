-- =============================================================================
-- DATABASE SKEMA LENGKAP & DATA SEED: rw7_temas
-- Website Profil & Tata Kelola RW 07 Temas
-- Kompatibel: MySQL 5.7+ / MySQL 8.0+ / MariaDB 10.3+
-- Karakter: utf8mb4 / utf8mb4_general_ci
-- Aman diimpor ulang (idempotent / repeatable import)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `rw7_temas` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rw7_temas`;

-- Nonaktifkan pengecekan foreign key selama drop/create
SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------------------------------
-- 1. DROP TABEL LAMA (URUTAN TERBALIK DEPENDENSI)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `login_attempts`;
DROP TABLE IF EXISTS `admin`;
DROP TABLE IF EXISTS `berita`;
DROP TABLE IF EXISTS `fasilitas`;
DROP TABLE IF EXISTS `umkm`;
DROP TABLE IF EXISTS `kontak_masuk`;
DROP TABLE IF EXISTS `konfigurasi`;
DROP TABLE IF EXISTS `pengurus`;
DROP TABLE IF EXISTS `pencapaian`;
DROP TABLE IF EXISTS `kegiatan_rutin`;
DROP TABLE IF EXISTS `keunggulan`;

SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- 2. TABEL: admin
-- Menyimpan akun pengelola panel admin
-- Kolom email disiapkan untuk fitur Forgot Password (Fase 2)
-- -----------------------------------------------------------------------------
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_admin_username` (`username`),
  UNIQUE KEY `idx_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 3. TABEL: password_resets (Fase 2: REQ-006, TCON-13..15)
-- Menyimpan token reset kata sandi sementara (berlaku 30 menit)
-- -----------------------------------------------------------------------------
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pwd_admin_id` (`admin_id`),
  KEY `idx_pwd_token_hash` (`token_hash`),
  CONSTRAINT `fk_password_resets_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 4. TABEL: login_attempts (Fase 3: TK-18, R-02)
-- Mencatat percobaan login gagal untuk rate limiting (brute force protection)
-- -----------------------------------------------------------------------------
CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `username` varchar(50) NOT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_ip_user_time` (`ip_address`, `username`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 5. TABEL: berita
-- Menyimpan artikel informasi & kegiatan warga
-- -----------------------------------------------------------------------------
CREATE TABLE `berita` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `excerpt` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` varchar(100) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_berita_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 6. TABEL: fasilitas
-- Menyimpan daftar sarana & prasarana umum desa
-- -----------------------------------------------------------------------------
CREATE TABLE `fasilitas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','tidak aktif','perbaikan') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 7. TABEL: umkm
-- Menyimpan katalog usaha mikro, kecil, dan menengah warga
-- -----------------------------------------------------------------------------
CREATE TABLE `umkm` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_usaha` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kategori` enum('kuliner','kerajinan','hiburan','jasa','toko') NOT NULL,
  `pemilik` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 8. TABEL: kontak_masuk (TK-17: disatukan dengan form publik & admin)
-- Menyimpan pesan dan aspirasi warga
-- -----------------------------------------------------------------------------
CREATE TABLE `kontak_masuk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `subjek` varchar(255) DEFAULT NULL,
  `pesan` text NOT NULL,
  `status_baca` enum('belum dibaca','sudah dibaca') NOT NULL DEFAULT 'belum dibaca',
  `waktu_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 9. TABEL: konfigurasi (TK-16, TK-08: setting teks dan media profil)
-- -----------------------------------------------------------------------------
CREATE TABLE `konfigurasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_setting` varchar(100) NOT NULL,
  `nilai_setting` text DEFAULT NULL,
  `tipe_halaman` varchar(50) DEFAULT 'umum',
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_konfigurasi_nama` (`nama_setting`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 10. TABEL: pengurus (TK-10, TK-16: struktur kepengurusan RW)
-- -----------------------------------------------------------------------------
CREATE TABLE `pengurus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `urutan_tampilan` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 11. TABEL: pencapaian (TK-16: prestasi dan penghargaan desa)
-- -----------------------------------------------------------------------------
CREATE TABLE `pencapaian` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(50) DEFAULT NULL,
  `judul_pencapaian` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `urutan_tampilan` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 12. TABEL: kegiatan_rutin (TK-16: agenda berkala warga)
-- -----------------------------------------------------------------------------
CREATE TABLE `kegiatan_rutin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(50) DEFAULT NULL,
  `nama_kegiatan` varchar(100) NOT NULL,
  `urutan_tampilan` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------------------------------
-- 13. TABEL: keunggulan (TK-16: keunggulan komunitas warga)
-- -----------------------------------------------------------------------------
CREATE TABLE `keunggulan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(50) DEFAULT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `urutan_tampilan` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =============================================================================
-- DATA SEED AWAL & AKUN PENGUJIAN
-- =============================================================================

-- Akun admin uji (Password: admin123)
-- Hash: $2y$10$F4YBoYibLkzorf0y2jLFMOm3D8HiDjYKAfpOceUJZRz1VxbBj9qA.
INSERT INTO `admin` (`id`, `username`, `email`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin@temas.desa.id', '$2y$10$F4YBoYibLkzorf0y2jLFMOm3D8HiDjYKAfpOceUJZRz1VxbBj9qA.', 'Administrator Web');

-- Seed Berita
INSERT INTO `berita` (`id`, `judul`, `slug`, `konten`, `excerpt`, `gambar`, `kategori`, `penulis`, `status`, `created_at`) VALUES
(1, 'Warga RW 7 Kompak Renovasi Musholla, Tunjukkan Semangat Gotong Royong', 'warga-rw-7-kompak-renovasi-musholla-tunjukkan-semangat-gotong-royong', 'Pada hari Minggu, 3 Agustus 2025, warga RW 7 Kelurahan Temas melaksanakan kegiatan kerja bakti untuk merenovasi musholla di wilayah tersebut. Renovasi difokuskan pada perbaikan bagian fisik seperti saluran air, pembersihan area sekitar, serta perbaikan ringan pada fasilitas ibadah.\r\n\r\nKegiatan ini melibatkan seluruh elemen masyarakat, mulai dari tokoh masyarakat, para pemuda, hingga warga umum. Semua bahu-membahu dalam membersihkan dan memperbaiki musholla.', 'Renovasi difokuskan pada perbaikan bagian fisik seperti saluran air dan fasilitas ibadah.', 'renovasimusholla.jpg', 'Kegiatan Warga', 'Admin', 'published', '2025-08-03 01:00:00');

-- Seed Fasilitas
INSERT INTO `fasilitas` (`id`, `nama`, `kategori`, `deskripsi`, `gambar`, `status`, `created_at`) VALUES
(1, 'Balai RW 07', 'Umum', 'Balai desa yang digunakan sebagai pusat kegiatan, pertemuan warga, dan acara kemasyarakatan di wilayah RW 7.', NULL, 'aktif', '2025-08-05 20:00:41');

-- Seed UMKM
INSERT INTO `umkm` (`id`, `nama_usaha`, `deskripsi`, `kategori`, `pemilik`, `alamat`, `kontak`, `email`, `gambar`, `status`, `created_at`) VALUES
(1, 'Warung Bu Siti', 'Produsen sate ongol-ongol dan aneka jajanan pasar tradisional khas Temas.', 'kuliner', 'Ibu Siti', 'RT 07 / RW 07', '081234567890', 'busiti@contoh.com', 'ongol-ongol.png', 'aktif', '2025-08-04 21:43:52');

-- Seed Kontak Masuk
INSERT INTO `kontak_masuk` (`id`, `nama`, `email`, `telepon`, `subjek`, `pesan`, `status_baca`, `waktu_kirim`) VALUES
(1, 'Budi Santoso', 'budi@contoh.com', '081298765432', 'Pertanyaan Jadwal Posyandu', 'Selamat pagi, mohon informasi jadwal kegiatan posyandu balita RW 07 untuk bulan ini. Terima kasih.', 'belum dibaca', '2025-08-10 09:30:00');

-- Seed Konfigurasi Profil Website
INSERT INTO `konfigurasi` (`nama_setting`, `nilai_setting`, `tipe_halaman`) VALUES
('tentang_page_title', 'Tentang RW 07 Temas', 'tentang'),
('tentang_page_description', 'Mengenal lebih dekat sejarah, keunggulan, dan budaya gotong royong yang menjadi kekuatan RW 07 Kelurahan Temas.', 'tentang'),
('tentang_deskripsi_utama', 'RW 07 Kelurahan Temas merupakan salah satu komunitas unggul di Kota Batu, Jawa Timur. Ditempat ini terdapat banyak sekali potensi UMKM dan makanan minuman produksi lokal.', 'tentang'),
('gambar_sejarah', '', 'tentang'),
('tradisi_judul', 'Tradisi & Budaya Gotong Royong', 'tentang'),
('tradisi_deskripsi', 'Semangat kebersamaan yang terus terjaga dalam setiap kegiatan kemasyarakatan, kerja bakti, dan peringatan hari besar.', 'tentang'),
('gambar_tradisi', '', 'tentang'),
('visi_text', 'Mewujudkan lingkungan RW 07 Temas yang bersih, berbudaya, rukun, dan berdaya secara ekonomi.', 'tentang'),
('misi_items', 'Meningkatkan kerukunan dan gotong royong antar warga\nMengembangkan potensi ekonomi lokal melalui UMKM\nMenjaga kebersihan dan kelestarian fasilitas lingkungan', 'tentang'),
('kontak_alamat', 'Jl. Pattimura Gg. VI, Kelurahan Temas, Kecamatan Batu, Kota Batu, Jawa Timur 65315', 'kontak'),
('kontak_telepon_rw', '+62 851-0001-5490', 'kontak'),
('kontak_telepon_sekretaris', '+62 896-3306-0343', 'kontak'),
('sosmed_facebook', 'https://facebook.com/groups/811546825674934/', 'sosmed'),
('sosmed_instagram', 'https://www.instagram.com/wong_glonggong', 'sosmed'),
('sosmed_youtube', 'https://youtu.be/14z0hmOCwPQ', 'sosmed');

-- Seed Pengurus
INSERT INTO `pengurus` (`id`, `nama`, `jabatan`, `deskripsi`, `foto`, `kontak`, `urutan_tampilan`, `created_at`) VALUES
(1, 'Sutrisno', 'Ketua RW 07', 'Melayani dan mengayomi seluruh warga RW 07 Temas.', NULL, '+62 851-0001-5490', 1, '2025-08-01 08:00:00');

-- Seed Pencapaian
INSERT INTO `pencapaian` (`id`, `icon`, `judul_pencapaian`, `keterangan`, `tahun`, `urutan_tampilan`, `created_at`) VALUES
(1, '🏆', 'Juara Kebersihan Lingkungan', 'Meraih penghargaan lingkungan terbersih tingkat kelurahan.', 2024, 1, '2025-08-01 08:00:00');

-- Seed Kegiatan Rutin
INSERT INTO `kegiatan_rutin` (`id`, `icon`, `nama_kegiatan`, `urutan_tampilan`, `created_at`) VALUES
(1, '🧹', 'Kerja Bakti Minggu Bersih', 1, '2025-08-01 08:00:00');

-- Seed Keunggulan
INSERT INTO `keunggulan` (`id`, `icon`, `judul`, `deskripsi`, `urutan_tampilan`, `created_at`) VALUES
(1, '🤝', 'Guyub Rukun', 'Kekeluargaan dan gotong royong warga yang solid dalam berbagai kegiatan.', 1, '2025-08-01 08:00:00');
