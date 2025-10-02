<?php
// =================================================================
// HALAMAN BERANDA - WEBSITE RW 07 TEMAS
// =================================================================

// Mengimpor konfigurasi database dan semua fungsi bantu
require_once 'config/database.php';

// Metadata Halaman (untuk digunakan di header.php)
$page_title = 'Beranda - Website RW 07 Temas';
$page_description = 'Selamat datang di website resmi RW 07 Kelurahan Temas, Kota Batu. Komunitas yang bersih, berbudaya, dan berdaya dengan potensi UMKM yang luar biasa.';

// --- KONEKSI DATABASE ---
$database = new Database();
$conn = $database->connect();

// --- PENGAMBILAN DATA DARI DATABASE ---

// 1. Mengambil 3 Berita Terbaru
try {
    $stmt_news = $conn->prepare("SELECT * FROM berita WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
    $stmt_news->execute();
    $latest_news = $stmt_news->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $latest_news = [];
}

// 2. Mengambil 3 UMKM Unggulan
try {
    $stmt_umkm = $conn->prepare("SELECT * FROM umkm WHERE status = 'aktif' ORDER BY created_at DESC LIMIT 3");
    $stmt_umkm->execute();
    $featured_umkm = $stmt_umkm->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $featured_umkm = [];
}

// Memasukkan file header template
include 'templates/header.php';
?>

    <section class="hero">
        <div class="container">
            <div class="hero-text">
                <h1 class="hero-title">Selamat Datang di Glonggong RW 07 Temas</h1>
                <p class="hero-subtitle">Komunitas Bersih, Berbudaya, dan Berdaya</p>
                <p class="hero-description">
                    RW 07 Kelurahan Temas merupakan salah satu komunitas unggul di Kota Batu, Jawa Timur. 
                    Ditempat ini terdapat banyak sekali UMKM dan belum banyak orang tau. Bahkan di tempat ini kaya 
                    akan makanan dan minuman produksi lokal.
                </p>
                <a href="tentang.php" class="btn-primary">Jelajahi RW 07</a>
            </div>
            <div class="hero-image">
                <img src="assets/images/hero-rw7(2).jpg" alt="Suasana guyub rukun di RW 07 Temas">
            </div>
        </div>
    </section>
    <section class="quick-links">
        <div class="container">
            <h2 class="section-title">Eksplorasi RW 07 Temas</h2>
            <div class="cards-grid">
                <div class="card">
                    <div class="card-image">
                        <img src="assets/images/umkm/umkm.png" alt="Produk UMKM warga RW 07 Temas">
                    </div>
                    <div class="card-content">
                        <h3>Potensi UMKM</h3>
                        <p>Jelajahi produk-produk unggulan dan usaha kreatif warga RW 07 yang penuh inovasi dan kualitas.</p>
                        <a href="umkm.php" class="card-link">Lihat UMKM →</a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-image">
                        <img src="assets/images/sarana&prasarana/sarana.png" alt="Fasilitas umum di RW 07 Temas">
                    </div>
                    <div class="card-content">
                        <h3>Sarana & Prasarana</h3>
                        <p>Temukan berbagai fasilitas dan infrastruktur penunjang kegiatan warga di lingkungan RW 07.</p>
                        <a href="sarana.php" class="card-link">Lihat Sarana & Prasarana →</a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-image">
                        <img src="assets/images/news/news.png" alt="Kegiatan warga RW 07 Temas">
                    </div>
                    <div class="card-content">
                        <h3>Berita Terkini</h3>
                        <p>Ikuti perkembangan terbaru, berbagai kegiatan, dan pencapaian warga RW 07 Kelurahan Temas.</p>
                        <a href="berita.php" class="card-link">Baca Berita →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php if (!empty($latest_news)): ?>
    <section class="latest-news">
        <div class="container">
            <h2 class="section-title">Berita Terbaru</h2>
            <div class="news-grid">
                <?php foreach ($latest_news as $news): ?>
                <article class="news-card">
                    <div class="news-image">
                        <a href="berita-detail.php?slug=<?php echo htmlspecialchars($news['slug']); ?>">
                            <img src="assets/images/news/<?php echo !empty($news['gambar']) ? htmlspecialchars($news['gambar']) : 'default-news.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($news['judul']); ?>">
                        </a>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span class="news-category"><?php echo htmlspecialchars(ucfirst($news['kategori'])); ?></span>
                            <span class="news-date"><?php echo format_date($news['created_at']); ?></span>
                        </div>
                        <h3><a href="berita-detail.php?slug=<?php echo htmlspecialchars($news['slug']); ?>"><?php echo htmlspecialchars($news['judul']); ?></a></h3>
                        <p><?php echo htmlspecialchars($news['excerpt']); ?></p>
                        <a href="berita-detail.php?slug=<?php echo htmlspecialchars($news['slug']); ?>" class="read-more">Baca Selengkapnya →</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="berita.php" class="btn-primary">Lihat Semua Berita</a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php if (!empty($featured_umkm)): ?>
    <section class="featured-umkm">
        <div class="container">
            <h2 class="section-title">UMKM Unggulan</h2>
            <div class="umkm-grid">
                <?php foreach ($featured_umkm as $umkm): ?>
                <div class="umkm-card">
                    <div class="umkm-image">
                        <img src="assets/images/umkm/<?php echo !empty($umkm['gambar']) ? htmlspecialchars($umkm['gambar']) : 'default-umkm.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($umkm['nama_usaha']); ?>">
                    </div>
                    <div class="umkm-content">
                        <span class="umkm-category"><?php echo htmlspecialchars(ucfirst($umkm['kategori'])); ?></span>
                        <h3><?php echo htmlspecialchars($umkm['nama_usaha']); ?></h3>
                        <p class="umkm-description"><?php echo htmlspecialchars(get_excerpt($umkm['deskripsi'], 100)); ?></p>
                        <div class="umkm-owner">
                            <strong>Oleh: <?php echo htmlspecialchars($umkm['pemilik']); ?></strong>
                        </div>
                        <?php if (!empty($umkm['kontak'])): ?>
                        <div class="umkm-contact">
                            <a href="https://wa.me/62<?php echo ltrim(htmlspecialchars($umkm['kontak']), '0'); ?>" target="_blank" rel="noopener noreferrer">📱 Hubungi Penjual</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="umkm.php" class="btn-primary">Lihat Semua UMKM</a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php
// Memasukkan file footer template
include 'templates/footer.php';
?>