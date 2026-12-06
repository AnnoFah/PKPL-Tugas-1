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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin-style.css">
    <link rel="icon" type="image/png" href="../assets/images/logo-rw7.png">
</head>
<body>

    <!-- Backdrop untuk layar mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="brand-logo-wrap">
                <img src="../assets/images/logo-rw7.png" alt="Logo RW 07" class="brand-logo-img">
            </div>
            <div class="brand-text-wrap">
                <span class="brand-title">RW 07 TEMAS</span>
                <span class="brand-subtitle">Tata Kelola Warga</span>
            </div>
            <div class="brand-status-dot" title="Sistem Aktif"></div>
        </div>

        <div class="sidebar-nav-container">
            <div class="sidebar-nav-section">
                <span class="sidebar-section-title">MENU UTAMA</span>
                <ul class="sidebar-menu">
                    <li>
                        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            </span>
                            <span class="nav-label">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="berita.php" class="<?php echo in_array($current_page, ['berita.php', 'berita_form.php']) ? 'active' : ''; ?>">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                            </span>
                            <span class="nav-label">Kelola Berita</span>
                        </a>
                    </li>
                    <li>
                        <a href="umkm.php" class="<?php echo in_array($current_page, ['umkm.php', 'umkm_form.php']) ? 'active' : ''; ?>">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            </span>
                            <span class="nav-label">Kelola UMKM</span>
                        </a>
                    </li>
                    <li>
                        <a href="fasilitas.php" class="<?php echo in_array($current_page, ['fasilitas.php', 'fasilitas_form.php']) ? 'active' : ''; ?>">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/></svg>
                            </span>
                            <span class="nav-label">Kelola Fasilitas</span>
                        </a>
                    </li>
                    <li>
                        <a href="kontak_masuk.php" class="<?php echo ($current_page == 'kontak_masuk.php') ? 'active' : ''; ?>">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <span class="nav-label">Pesan Masuk</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-nav-section">
                <span class="sidebar-section-title">KONTEN KOMUNITAS</span>
                <ul class="sidebar-menu">
                    <li class="has-submenu <?php echo in_array($current_page, ['keunggulan.php', 'kegiatan_rutin.php', 'pencapaian.php', 'pengurus.php']) ? 'active' : ''; ?>">
                        <a href="#">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                            </span>
                            <span class="nav-label">Konten 'Tentang'</span>
                            <span class="submenu-arrow">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </a>
                        <ul class="submenu">
                            <li><a href="keunggulan.php" class="<?php echo ($current_page == 'keunggulan.php') ? 'active' : ''; ?>">Kelola Keunggulan</a></li>
                            <li><a href="kegiatan_rutin.php" class="<?php echo ($current_page == 'kegiatan_rutin.php') ? 'active' : ''; ?>">Kelola Kegiatan</a></li>
                            <li><a href="pencapaian.php" class="<?php echo ($current_page == 'pencapaian.php') ? 'active' : ''; ?>">Kelola Pencapaian</a></li>
                            <li><a href="pengurus.php" class="<?php echo ($current_page == 'pengurus.php') ? 'active' : ''; ?>">Kelola Pengurus</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="sidebar-nav-section">
                <span class="sidebar-section-title">SISTEM & AKSES</span>
                <ul class="sidebar-menu">
                    <li>
                        <a href="pengaturan.php" class="<?php echo ($current_page == 'pengaturan.php') ? 'active' : ''; ?>">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                            </span>
                            <span class="nav-label">Pengaturan Website</span>
                        </a>
                    </li>
                    <li>
                        <a href="../index.php" target="_blank" class="nav-external">
                            <span class="nav-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            </span>
                            <span class="nav-label">Buka Web Publik</span>
                            <span class="external-pill">↗</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="sidebar-footer-card">
            <div class="sfc-avatar">
                <span><?php echo strtoupper(substr($_SESSION['admin_nama'] ?? 'A', 0, 1)); ?></span>
            </div>
            <div class="sfc-info">
                <span class="sfc-name"><?php echo htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?></span>
                <span class="sfc-role">RW 07 Kel. Temas</span>
            </div>
            <a href="logout.php" class="sfc-logout" title="Logout">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </a>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="admin-header">
            <div class="header-left">
                <div class="hamburger-menu" id="hamburgerBtn" title="Buka Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div class="header-breadcrumb">
                    <span class="hb-badge">RW 07 TEMAS</span>
                    <span class="hb-separator">/</span>
                    <span class="hb-active"><?php 
                        $page_names = [
                            'dashboard.php' => 'Dashboard',
                            'berita.php' => 'Kelola Berita',
                            'berita_form.php' => 'Formulir Berita',
                            'umkm.php' => 'Kelola UMKM',
                            'umkm_form.php' => 'Formulir UMKM',
                            'fasilitas.php' => 'Kelola Fasilitas',
                            'fasilitas_form.php' => 'Formulir Fasilitas',
                            'kontak_masuk.php' => 'Pesan Masuk',
                            'keunggulan.php' => 'Kelola Keunggulan',
                            'keunggulan_form.php' => 'Formulir Keunggulan',
                            'kegiatan_rutin.php' => 'Kelola Kegiatan Rutin',
                            'kegiatan_rutin_form.php' => 'Formulir Kegiatan Rutin',
                            'pencapaian.php' => 'Kelola Pencapaian',
                            'pencapaian_form.php' => 'Formulir Pencapaian',
                            'pengurus.php' => 'Kelola Pengurus RW',
                            'pengurus_form.php' => 'Formulir Pengurus',
                            'pengaturan.php' => 'Pengaturan Website'
                        ];
                        echo $page_names[$current_page] ?? 'Panel Administrasi';
                    ?></span>
                </div>
            </div>

            <div class="header-right">
                <a href="../index.php" target="_blank" class="header-btn-web" title="Lihat Website Utama">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    <span>Lihat Web</span>
                </a>

                <div class="header-date-badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span><?php echo date('d M Y'); ?></span>
                </div>

                <div class="user-info">
                    <div class="user-avatar-circle">
                        <?php echo strtoupper(substr($_SESSION['admin_nama'] ?? 'A', 0, 1)); ?>
                    </div>
                    <div class="user-text-meta">
                        <span class="user-name-title"><?php echo htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?></span>
                        <span class="user-role-badge">Administrator</span>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Logout
                    </a>
                </div>
            </div>
        </header>