--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Dumping data for table `admin`
--

INSERT INTO `admin` VALUES
(1,'admin','$2y$10$I.8fz3utF3avtvvwxzja4eWMG3eHN0UWLJDl3JWuBMQPPzrm8JXXK','Administrator Web');


--
-- Table structure for table `berita`
--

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
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

/*!40000 ALTER TABLE `berita` DISABLE KEYS */;
INSERT INTO `berita` VALUES
(4,'Warga RW 7 Kompak Renovasi Musholla, Tunjukkan Semangat Gotong Royong','warga-rw-7-kompak-renovasi-musholla-tunjukkan-semangat-gotong-royong','Pada hari Minggu, 3 Agustus 2025, warga RW 7 Kelurahan Temas melaksanakan kegiatan kerja bakti untuk merenovasi musholla di wilayah tersebut. Renovasi difokuskan pada perbaikan bagian fisik seperti saluran air, pembersihan area sekitar, serta perbaikan ringan pada fasilitas ibadah.\r\n\r\nKegiatan ini melibatkan seluruh elemen masyarakat, mulai dari tokoh masyarakat, para pemuda, hingga warga umum. Semua bahu-membahu dalam membersihkan dan memperbaiki musholla. Tujuan utama dari kegiatan ini adalah untuk menciptakan tempat ibadah yang lebih nyaman dan bersih bagi warga sekitar, sekaligus mempererat semangat gotong royong dan kebersamaan.\r\n\r\nKegiatan berjalan dengan lancar dan penuh semangat, mencerminkan kekompakan dan kepedulian warga RW 7 dalam menjaga serta memperbaiki fasilitas umum yang bermanfaat bagi semua.','','renovasimusholla.jpg','Kegiatan Warga','Admin ','published','2025-08-03 01:00:00','2025-08-21 06:21:15'),

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL COMMENT 'Nama file gambar untuk fasilitas',
  `status` enum('aktif','tidak aktif','perbaikan') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` VALUES
(1,'Balai Desa RW 07','Umum','Balai desa yang digunakan sebagai pusat kegiatan, pertemuan warga, dan acara-acara kemasyarakatan di wilayah RW 7.',NULL,'aktif','2025-08-05 20:00:41','2025-08-21 06:07:59');

--
-- Table structure for table `umkm`
--

CREATE TABLE `umkm` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_usaha` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kategori` enum('kuliner','kerajinan','hiburan','jasa','toko') NOT NULL,
  `pemilik` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kontak` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `umkm`
--

INSERT INTO `umkm` VALUES
(1,'Ongol-Ongol Tradisional','Produsen Sate Ongol-ongol','kuliner','','RT 07 / RW 07','','','ongol-ongol.png','aktif','2025-08-04 21:43:52','2025-08-14 02:10:09'),
