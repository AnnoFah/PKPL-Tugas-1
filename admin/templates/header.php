<?php
// Dapatkan nama file saat ini untuk menandai link navigasi yang aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Website RW 07 Temas</title>
    <link rel="stylesheet" href="assets/css/admin-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            Admin RW 07
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a>
            </li>
            <li>
                <a href="berita.php" class="<?php echo in_array($current_page, ['berita.php', 'berita_form.php']) ? 'active' : ''; ?>">Kelola Berita</a>
            </li>
            <li>
                <a href="umkm.php" class="<?php echo in_array($current_page, ['umkm.php', 'umkm_form.php']) ? 'active' : ''; ?>">Kelola UMKM</a>
            </li>
            <li>
                <a href="fasilitas.php" class="<?php echo in_array($current_page, ['fasilitas.php', 'fasilitas_form.php']) ? 'active' : ''; ?>">Kelola Fasilitas</a>
            </li>
            <li>
                <a href="kontak_masuk.php" class="<?php echo ($current_page == 'kontak_masuk.php') ? 'active' : ''; ?>">Pesan Masuk</a>
            </li>

            <li class="has-submenu <?php echo in_array($current_page, ['keunggulan.php', 'kegiatan_rutin.php', 'pencapaian.php', 'pengurus.php']) ? 'active' : ''; ?>">
                <a href="#">Konten Halaman 'Tentang'</a>
                <ul class="submenu">
                    <li><a href="keunggulan.php">Kelola Keunggulan</a></li>
                    <li><a href="kegiatan_rutin.php">Kelola Kegiatan</a></li>
                    <li><a href="pencapaian.php">Kelola Pencapaian</a></li>
                    <li><a href="pengurus.php">Kelola Pengurus</a></li>
                </ul>
            </li>

            <li>
                <a href="pengaturan.php" class="<?php echo ($current_page == 'pengaturan.php') ? 'active' : ''; ?>">Pengaturan</a>
            </li>
        </ul>
    </aside>


    <div class="main-wrapper">
        <header class="admin-header">
            <div class="hamburger-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="user-info">
                Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></strong>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </header>