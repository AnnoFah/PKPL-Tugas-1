<?php
// 1. Panggil si "satpam" untuk memastikan hanya admin yang bisa akses
require_once 'auth.php';

// 2. Panggil koneksi database untuk mengambil data statistik
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel statistik
$total_berita = 0;
$total_umkm = 0;
$total_fasilitas = 0;

try {
    // Hitung total berita
    $stmt_berita = $conn->query("SELECT COUNT(*) FROM berita");
    $total_berita = $stmt_berita->fetchColumn();

    // Hitung total UMKM
    $stmt_umkm = $conn->query("SELECT COUNT(*) FROM umkm");
    $total_umkm = $stmt_umkm->fetchColumn();

    // Hitung total Fasilitas
    $stmt_fasilitas = $conn->query("SELECT COUNT(*) FROM fasilitas");
    $total_fasilitas = $stmt_fasilitas->fetchColumn();

    // Hitung total pesan masuk
    $stmt_pesan = $conn->query("SELECT COUNT(*) FROM kontak_masuk WHERE status_baca = 'belum dibaca'");
    $total_pesan_baru = $stmt_pesan->fetchColumn();

} catch (PDOException $e) {
    // Biarkan statistik 0 jika ada error koneksi
}


// 3. Panggil header template admin
require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1>Dashboard</h1>
    </div>

    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>!</h2>
    <p>Ini adalah pusat kendali website RW 07 Temas. Gunakan menu di samping untuk mengelola konten.</p>

    <div class="dashboard-widgets">
        <div class="widget">
            <div class="widget-icon">📰</div>
            <div class="widget-info">
                <span class="widget-value"><?php echo $total_berita; ?></span>
                <span class="widget-title">Total Berita</span>
            </div>
            <a href="berita.php" class="widget-link">Kelola Berita →</a>
        </div>
        
        <div class="widget">
            <div class="widget-icon">🛍️</div>
            <div class="widget-info">
                <span class="widget-value"><?php echo $total_umkm; ?></span>
                <span class="widget-title">Total UMKM</span>
            </div>
            <a href="umkm.php" class="widget-link">Kelola UMKM →</a>
        </div>
        
        <div class="widget">
            <div class="widget-icon">🏛️</div>
            <div class="widget-info">
                <span class="widget-value"><?php echo $total_fasilitas; ?></span>
                <span class="widget-title">Total Fasilitas</span>
            </div>
            <a href="fasilitas.php" class="widget-link">Kelola Fasilitas →</a>
        </div>

        <div class="widget">
            <div class="widget-icon">📧</div>
            <div class="stat-info">
                <span class="widget-value"><?php echo $total_pesan_baru; ?></span>
                <span class="widget-title">Pesan Baru</span>
            </div>
            <a href="kontak_masuk.php" class="stat-link">Lihat Pesan Masuk →</a>
        </div>
    </div>


</main>
<?php
// 4. Panggil footer template admin
require_once 'templates/footer.php';
?>