<?php
require_once 'config/database.php';

// Ambil data kontak dari database
$settings_db = new Database();
$conn_settings = $settings_db->connect();
try {
    $stmt_settings = $conn_settings->query("SELECT nama_setting, nilai_setting FROM konfigurasi WHERE tipe_halaman IN ('kontak', 'sosmed')");
    $settings = $stmt_settings->fetchAll(PDO::FETCH_KEY_PAIR); 
} catch (PDOException $e) { $settings = []; }


// Page metadata
$page_title = 'Informasi Kontak';
$page_description = 'Hubungi kami untuk informasi lebih lanjut tentang RW 7 Kelurahan Temas atau kunjungan ke komunitas kami.';

// Handle form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $conn = $database->connect();
    
    $nama = sanitize_input($_POST['nama']);
    $email = sanitize_input($_POST['email']);
    $telepon = sanitize_input($_POST['telepon']);
    $subjek = sanitize_input($_POST['subjek']);
    $pesan = sanitize_input($_POST['pesan']);
    
    if (empty($nama) || empty($email) || empty($pesan)) {
        $error_message = 'Nama, Email, dan Pesan wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Format email tidak valid.';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO kontak_masuk (nama, email, telepon, subjek, pesan) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$nama, $email, $telepon, $subjek, $pesan])) {
                $success_message = 'Terima kasih! Pesan Anda telah berhasil dikirim.';
            } else {
                $error_message = 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.';
            }
        } catch(PDOException $e) {
            $error_message = 'Terjadi kesalahan sistem. Silakan coba lagi nanti.';
        }
    }
}

include 'templates/header.php';
?>

    <section class="page-header">
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p>Kami senang mendengar dari Anda. Silakan gunakan informasi di bawah atau kirim pesan melalui formulir.</p>
        </div>
    </section>

    <section class="contact-page">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <h2>Informasi Detail</h2>
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div class="contact-details">
                            <p><strong>Alamat</strong></p>
                            <p><?php echo nl2br(htmlspecialchars($settings['kontak_alamat'] ?? 'Alamat belum diatur.')); ?></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">📱</div>
                        <div class="contact-details">
                            <p><strong>Telepon & WhatsApp</strong></p>
                            <p>Ketua RW: <a href="https://wa.me/62<?php echo preg_replace('/[^0-9]/', '', $settings['kontak_telepon_rw'] ?? ''); ?>"><?php echo htmlspecialchars($settings['kontak_telepon_rw'] ?? 'N/A'); ?></a></p>
                            <p>Sekretaris: <a href="https://wa.me/62<?php echo preg_replace('/[^0-9]/', '', $settings['kontak_telepon_sekretaris'] ?? ''); ?>"><?php echo htmlspecialchars($settings['kontak_telepon_sekretaris'] ?? 'N/A'); ?></a></p>
                        </div>
                    </div>

                    <h2>Media Sosial</h2>
                    <div class="social-links">
                        <a href="<?php echo htmlspecialchars($settings['sosmed_facebook'] ?? 'https://facebook.com/groups/811546825674934/'); ?>" class="social-link" target="_blank">📘 Facebook</a>
                        <a href="<?php echo htmlspecialchars($settings['sosmed_instagram'] ?? 'https://www.instagram.com/wong_glonggong?igsh=MTRjaXJhcm9xbXY2Ng=='); ?>" class="social-link" target="_blank">📷 Instagram</a>
                        <a href="<?php echo htmlspecialchars($settings['sosmed_youtube'] ?? 'https://youtu.be/14z0hmOCwPQ?si=NUpTXj7BJg1fPqwJ'); ?>" class="social-link" target="_blank">📺 YouTube</a>
                    </div>
                </div>

                <div class="contact-form-wrapper">
                    <h2>Kirim Pesan Langsung</h2>
                    <form class="contact-form" method="POST" action="kontak.php">
                        <?php if($success_message): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>
                        <?php if($error_message): ?><div class="alert alert-error"><?php echo $error_message; ?></div><?php endif; ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Alamat Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="telepon">Nomor Telepon (Opsional)</label>
                            <input type="tel" id="telepon" name="telepon">
                        </div>
                        <div class="form-group">
                            <label for="subjek">Subjek Pesan</label>
                            <input type="text" id="subjek" name="subjek">
                        </div>
                        <div class="form-group">
                            <label for="pesan">Isi Pesan</label>
                            <textarea id="pesan" name="pesan" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="map-section">
        <div class="container">
            <h2 class="section-title">Lokasi Kami di Peta</h2>
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15807.57521998593!2d112.51185966953047!3d-7.90691510260662!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e78810c9301923d%3A0x4027a76e3530bd0!2sTemas%2C%20Kec.%20Batu%2C%20Kota%20Batu%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1724520658485!5m2!1sid!2sid" 
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <p class="map-note">
                    Peta di atas menunjukkan lokasi Kelurahan Temas, Kota Batu. Lokasi RW 07 berada di dalam wilayah kelurahan ini, dengan titik yang lebih spesifik berada di sekitar area Masjid Putih Daarusshalikhin, Jl. Patimura.
                </p>
            </div>
        </div>
    </section>
    
    <section class="faq">
        <div class="container">
            <h2 class="section-title">Pertanyaan Umum (FAQ)</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Bagaimana cara mendaftar UMKM di website ini?</h4>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Untuk mendaftarkan UMKM Anda agar tampil di website, silakan hubungi Sekretaris RW melalui nomor WhatsApp yang tertera di atas. Anda akan diminta untuk memberikan data usaha, deskripsi singkat, dan beberapa foto produk.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Apakah ada biaya untuk kunjungan studi banding?</h4>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Pada dasarnya tidak ada biaya resmi. Namun, untuk kunjungan dalam bentuk rombongan atau studi banding, sangat disarankan untuk berkoordinasi terlebih dahulu dengan Ketua RW agar kami dapat memberikan sambutan dan persiapan terbaik.</p>
                    </div>
                </div>
                 <div class="faq-item">
                    <div class="faq-question">
                        <h4>Bagaimana cara berpartisipasi dalam kegiatan warga?</h4>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Informasi mengenai kegiatan rutin seperti kerja bakti, pengajian, atau acara khusus akan diumumkan melalui grup WhatsApp warga dan papan pengumuman di lingkungan RW. Warga dari luar RW yang ingin berpartisipasi dapat menghubungi pengurus untuk info lebih lanjut.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'templates/footer.php'; ?>