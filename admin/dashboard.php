<?php
// 1. Panggil autentikasi untuk memastikan hanya admin yang bisa akses
require_once 'auth.php';

// 2. Panggil koneksi database untuk mengambil data statistik
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel statistik
$total_berita = 0;
$total_umkm = 0;
$total_fasilitas = 0;
$total_pesan_baru = 0;

try {
    // Hitung total berita
    $stmt_berita = $conn->query("SELECT COUNT(*) FROM berita");
    $total_berita = (int)$stmt_berita->fetchColumn();

    // Hitung total UMKM
    $stmt_umkm = $conn->query("SELECT COUNT(*) FROM umkm");
    $total_umkm = (int)$stmt_umkm->fetchColumn();

    // Hitung total Fasilitas
    $stmt_fasilitas = $conn->query("SELECT COUNT(*) FROM fasilitas");
    $total_fasilitas = (int)$stmt_fasilitas->fetchColumn();

    // Hitung total pesan masuk belum dibaca
    $stmt_pesan = $conn->query("SELECT COUNT(*) FROM kontak_masuk WHERE status_baca = 'belum dibaca'");
    $total_pesan_baru = (int)$stmt_pesan->fetchColumn();

} catch (PDOException $e) {
    // Biarkan statistik 0 jika ada error koneksi
}

// 3. Panggil header template admin
require_once 'templates/header.php';
?>

<main class="content">
    <!-- Hero Banner Selamat Datang -->
    <div class="dashboard-hero-banner">
        <div class="hero-content">
            <span class="hero-badge-pill">🍃 Portal Tata Kelola Komunitas Modern</span>
            <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>! 👋</h2>
            <p>Ini adalah pusat kendali website RW 07 Kelurahan Temas, Kota Batu. Pantau publikasi berita desa, potensi UMKM warga, sarana lingkungan, dan komunikasi warga secara terpadu.</p>
            <div class="hero-stats-row">
                <span class="hero-pill-info">📍 RW 07 Dusun Glonggong, Temas</span>
                <span class="hero-pill-info">⚡ Server Database Aktif</span>
                <span class="hero-pill-info">📅 <?php echo date('d F Y'); ?></span>
            </div>
        </div>
    </div>

    <div class="content-header">
        <h1>Ringkasan Statistik Lingkungan</h1>
        <p>Data metrik terkini yang tersinkronisasi langsung dengan portal website publik.</p>
    </div>

    <!-- 4 Widget Utama (Sesuai Struktur Asli + Desain Modern) -->
    <div class="dashboard-widgets">
        <div class="widget">
            <div class="widget-icon">📰</div>
            <div class="widget-info">
                <span class="widget-value"><?php echo $total_berita; ?></span>
                <span class="widget-title">Total Berita & Artikel</span>
            </div>
            <a href="berita.php" class="widget-link">Kelola Berita →</a>
        </div>
        
        <div class="widget">
            <div class="widget-icon">🛍️</div>
            <div class="widget-info">
                <span class="widget-value"><?php echo $total_umkm; ?></span>
                <span class="widget-title">Total UMKM Warga</span>
            </div>
            <a href="umkm.php" class="widget-link">Kelola UMKM →</a>
        </div>
        
        <div class="widget">
            <div class="widget-icon">🏛️</div>
            <div class="widget-info">
                <span class="widget-value"><?php echo $total_fasilitas; ?></span>
                <span class="widget-title">Sarana & Fasilitas</span>
            </div>
            <a href="fasilitas.php" class="widget-link">Kelola Fasilitas →</a>
        </div>

        <div class="widget">
            <div class="widget-icon">📧</div>
            <div class="stat-info">
                <span class="widget-value"><?php echo $total_pesan_baru; ?></span>
                <span class="widget-title">Pesan Warga Baru</span>
            </div>
            <a href="kontak_masuk.php" class="stat-link">Lihat Pesan Masuk →</a>
        </div>
    </div>

    <!-- Aksi Cepat Pengelolaan (Fitur Akselerasi Tambahan) -->
    <div class="quick-actions-panel">
        <h3 class="section-subheading">⚡ Aksi Cepat Pengelolaan</h3>
        <div class="quick-actions-grid">
            <a href="berita_form.php" class="qa-card">
                <div class="qa-icon-wrap">✍️</div>
                <div class="qa-text-wrap">
                    <span class="qa-title">Tulis Berita Baru</span>
                    <span class="qa-desc">Publikasikan kegiatan warga</span>
                </div>
            </a>
            <a href="umkm_form.php" class="qa-card">
                <div class="qa-icon-wrap">🏪</div>
                <div class="qa-text-wrap">
                    <span class="qa-title">Daftarkan UMKM</span>
                    <span class="qa-desc">Tambah promosi usaha warga</span>
                </div>
            </a>
            <a href="fasilitas_form.php" class="qa-card">
                <div class="qa-icon-wrap">🏡</div>
                <div class="qa-text-wrap">
                    <span class="qa-title">Tambah Fasilitas</span>
                    <span class="qa-desc">Perbarui sarana & prasarana</span>
                </div>
            </a>
            <a href="pengaturan.php" class="qa-card">
                <div class="qa-icon-wrap">⚙️</div>
                <div class="qa-text-wrap">
                    <span class="qa-title">Pengaturan Website</span>
                    <span class="qa-desc">Visi, misi, kontak & foto</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Informasi Profil RW 07 Temas -->
    <div class="card" style="margin-top: 1.5rem; background: #ffffff;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
            <div>
                <h3 style="margin-bottom: 0.25rem;">Rukun Warga 07 Kelurahan Temas</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem;">Slogan: <em>"Bersama Kita Bisa - Komunitas Bersih, Berbudaya, dan Berdaya"</em></p>
            </div>
            <a href="../index.php" target="_blank" class="btn-sm" style="background-color: var(--primary);">
                🌐 Buka Website Publik
            </a>
        </div>
        <p style="font-size: 0.92rem; color: var(--text-body); line-height: 1.7;">
            Website ini dirancang untuk mempermudah tata kelola administrasi warga, memperkenalkan potensi produk UMKM lokal, mempublikasikan kegiatan sosial kemasyarakatan, serta menjembatani aspirasi masyarakat RW 07 Kelurahan Temas, Kota Batu.
        </p>
    </div>

</main>

<?php
// 4. Panggil footer template admin
require_once 'templates/footer.php';
?>