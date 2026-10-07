-- =============================================================================
-- SKRIP MIGRASI (ALTER TABLE & SKEMA BARU): config/database_fix.sql
-- Menyesuaikan database versi lama ke skema lengkap SQA (Fase 1-3)
-- =============================================================================

USE `rw7_temas`;

-- 1. Tambah kolom email pada tabel admin jika belum ada
SET @dbname = DATABASE();
SET @tablename = "admin";
SET @columnname = "email";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      TABLE_SCHEMA = @dbname
      AND TABLE_NAME = @tablename
      AND COLUMN_NAME = @columnname
  ) > 0,
  "SELECT 1",
  "ALTER TABLE admin ADD COLUMN email VARCHAR(100) DEFAULT NULL UNIQUE AFTER username"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- 2. Buat tabel password_resets jika belum ada
CREATE TABLE IF NOT EXISTS `password_resets` (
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

-- 3. Buat tabel login_attempts jika belum ada
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `username` varchar(50) NOT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_ip_user_time` (`ip_address`, `username`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Buat tabel kontak_masuk jika belum ada
CREATE TABLE IF NOT EXISTS `kontak_masuk` (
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

-- 5. Buat tabel konfigurasi jika belum ada
CREATE TABLE IF NOT EXISTS `konfigurasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_setting` varchar(100) NOT NULL,
  `nilai_setting` text DEFAULT NULL,
  `tipe_halaman` varchar(50) DEFAULT 'umum',
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_konfigurasi_nama` (`nama_setting`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Buat tabel pengurus jika belum ada
CREATE TABLE IF NOT EXISTS `pengurus` (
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

-- 7. Buat tabel pencapaian jika belum ada
CREATE TABLE IF NOT EXISTS `pencapaian` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(50) DEFAULT NULL,
  `judul_pencapaian` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `urutan_tampilan` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 8. Buat tabel kegiatan_rutin jika belum ada
CREATE TABLE IF NOT EXISTS `kegiatan_rutin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(50) DEFAULT NULL,
  `nama_kegiatan` varchar(100) NOT NULL,
  `urutan_tampilan` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 9. Buat tabel keunggulan jika belum ada
CREATE TABLE IF NOT EXISTS `keunggulan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(50) DEFAULT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `urutan_tampilan` int(11) NOT NULL DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 10. Isi data konfigurasi default jika belum terisi
INSERT IGNORE INTO `konfigurasi` (`nama_setting`, `nilai_setting`, `tipe_halaman`) VALUES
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
