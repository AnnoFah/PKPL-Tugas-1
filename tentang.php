<?php
require_once 'config/database.php';

// Koneksi Database
$database = new Database();
$conn = $database->connect();

// 1. Ambil semua data dari tabel konfigurasi
try {
    $stmt_settings = $conn->query("SELECT nama_setting, nilai_setting FROM konfigurasi");
    $settings = $stmt_settings->fetchAll(PDO::FETCH_KEY_PAIR); 
} catch (PDOException $e) { $settings = []; }

// 2. Ambil data pengurus
try {
    $stmt_pengurus = $conn->query("SELECT * FROM pengurus ORDER BY urutan_tampilan ASC, id ASC");
    $pengurus_list = $stmt_pengurus->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $pengurus_list = []; }

// 3. Ambil data keunggulan
try {
    $stmt_keunggulan = $conn->query("SELECT * FROM keunggulan ORDER BY urutan_tampilan ASC, id ASC");
    $keunggulan_list = $stmt_keunggulan->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $keunggulan_list = []; }

// 4. Ambil data kegiatan rutin
try {
    $stmt_kegiatan = $conn->query("SELECT * FROM kegiatan_rutin ORDER BY urutan_tampilan ASC, id ASC");
    $kegiatan_list = $stmt_kegiatan->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $kegiatan_list = []; }

// 5. Ambil data pencapaian
try {
    $stmt_pencapaian = $conn->query("SELECT * FROM pencapaian ORDER BY tahun DESC, urutan_tampilan ASC");
    $pencapaian_list = $stmt_pencapaian->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $pencapaian_list = []; }


// Page metadata dinamis dari database
$page_title = $settings['tentang_page_title'] ?? 'Tentang RW 07';
$page_description = $settings['tentang_page_description'] ?? 'Mengenal lebih dekat sejarah, keunggulan, dan budaya gotong royong yang menjadi kekuatan RW 07 Kelurahan Temas.';

include 'templates/header.php';
?>

    <section class="page-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($page_title); ?></h1>
            <p><?php echo htmlspecialchars($page_description); ?></p>
        </div>
    </section>

    <section class="section-intro">
        <div class="container">
            <div class="content-grid">
                <div class="content-text">
                    <h2>Tentang RW 07</h2>
                    <p><?php echo nl2br(htmlspecialchars($settings['tentang_deskripsi_utama'] ?? 'Deskripsi tentang RW 07 belum diatur di panel admin.')); ?></p>
                </div>
                <div class="content-image">
                    <img src="assets/images/about/<?php echo htmlspecialchars($settings['gambar_sejarah'] ?? 'default-about.jpg'); ?>" alt="Sejarah dan Identitas RW 07">
                </div>
            </div>
        </div>
    </section>

    <section class="info-cards-section">
        <div class="container">
            <h2 class="section-title">Keunggulan Kami</h2>
            <div class="info-cards-grid">
                <?php if (!empty($keunggulan_list)): ?>
                    <?php foreach($keunggulan_list as $item): ?>
                    <div class="info-card">
                        <div class="info-card-icon"><?php echo htmlspecialchars($item['icon']); ?></div>
                        <h3><?php echo htmlspecialchars($item['judul']); ?></h3>
                        <p><?php echo htmlspecialchars($item['deskripsi']); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center;">Data keunggulan belum ditambahkan.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-feature">
        <div class="container">
            <div class="content-grid reverse">
                <div class="content-image">
                    <img src="assets/images/about/<?php echo htmlspecialchars($settings['gambar_tradisi'] ?? 'default-about.jpg'); ?>" alt="Sejarah dan Identitas RW 07">
                </div>
                <div class="content-text">
                    <h2>Tradisi dan Budaya</h2>
                    <h3><?php echo htmlspecialchars($settings['tradisi_judul'] ?? 'Selamatan Desa Temas'); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($settings['tradisi_deskripsi'] ?? 'Deskripsi tradisi belum diatur.')); ?></p>
                    
                    <h4>Kegiatan Rutin Komunitas</h4>
                    <ul class="tradition-list">
                        <?php if (!empty($kegiatan_list)): ?>
                            <?php foreach($kegiatan_list as $item): ?>
                            <li><?php echo htmlspecialchars($item['icon']); ?> <?php echo htmlspecialchars($item['nama_kegiatan']); ?></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>Data kegiatan belum ditambahkan.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="leadership">
        <div class="container">
            <h2 class="section-title">Struktur Pengurus</h2>
            <div class="leadership-grid">
                <?php if (empty($pengurus_list)): ?>
                    <p style="text-align:center;">Data pengurus belum ditambahkan di panel admin.</p>
                <?php else: ?>
                    <?php foreach ($pengurus_list as $pengurus): ?>
                    <div class="leader-card">
                    <div class="leader-photo">
                            <img src="assets/images/leaders/<?php echo !empty($pengurus['foto']) ? htmlspecialchars($pengurus['foto']) : 'default-person.jpg'; ?>" 
                                alt="<?php echo htmlspecialchars($pengurus['nama']); ?>">
                        </div>
                        <div class="leader-info">
                            <h3><?php echo htmlspecialchars($pengurus['nama']); ?></h3>
                            <p class="leader-position"><?php echo htmlspecialchars($pengurus['jabatan']); ?></p>
                            <?php if (!empty($pengurus['deskripsi'])): ?>
                            <p class="leader-description">
                                <?php echo htmlspecialchars($pengurus['deskripsi']); ?>
                            </p>
                            <?php endif; ?>
                            <?php if (!empty($pengurus['kontak'])): ?>
                            <div class="leader-contact">
                                <a href="https://wa.me/62<?php echo ltrim(preg_replace('/[^0-9]/', '', $pengurus['kontak']), '0'); ?>" target="_blank">📱 Hubungi</a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="vision-mission">
        <div class="container">
            <div class="vm-grid">
                <div class="vm-item">
                    <div class="vm-icon">🎯</div>
                    <h3>Visi</h3>
                    <p><?php echo htmlspecialchars($settings['visi_text'] ?? 'Visi belum diatur di panel admin.'); ?></p>
                </div>
                <div class="vm-item">
                    <div class="vm-icon">🚀</div>
                    <h3>Misi</h3>
                    <ul>
                        <?php $misi_items = !empty($settings['misi_items']) ? explode("\n", trim($settings['misi_items'])) : []; ?>
                        <?php if (!empty($misi_items)): ?>
                            <?php foreach($misi_items as $item): ?>
                            <li><?php echo htmlspecialchars(trim($item)); ?></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>Misi belum diatur di panel admin.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="achievements">
        <div class="container">
            <h2 class="section-title">Pencapaian dan Penghargaan</h2>
            <div class="achievements-grid">
                <?php if (empty($pencapaian_list)): ?>
                    <p style="text-align:center;">Data pencapaian belum ditambahkan.</p>
                <?php else: ?>
                    <?php foreach($pencapaian_list as $item): ?>
                    <div class="achievement-item">
                        <div class="achievement-icon"><?php echo htmlspecialchars($item['icon']); ?></div>
                        <h4><?php echo htmlspecialchars($item['judul_pencapaian']); ?></h4>
                        <p><?php echo htmlspecialchars($item['keterangan']); ?> - <?php echo htmlspecialchars($item['tahun']); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php include 'templates/footer.php'; ?>