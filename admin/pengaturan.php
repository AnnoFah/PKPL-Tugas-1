<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();
$message = '';

// Proses saat form disimpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $conn->beginTransaction();

        // 1. Proses update untuk data teks (dari $_POST)
        foreach ($_POST as $nama_setting => $nilai_setting) {
            $stmt = $conn->prepare("UPDATE konfigurasi SET nilai_setting = ? WHERE nama_setting = ?");
            $stmt->execute([trim($nilai_setting), $nama_setting]);
        }
        
        // 2. Proses upload gambar (dari $_FILES)
        $upload_dir = '../assets/images/about/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

        // Fungsi untuk menangani upload satu gambar
        function handle_image_upload($file_input_name, $setting_name, $conn, $upload_dir, $allowed_types) {
            if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES[$file_input_name];

                // Validasi tipe file
                if (!in_array($file['type'], $allowed_types)) {
                    throw new Exception("Error: Tipe file untuk $setting_name tidak diizinkan. Harap upload JPG, PNG, atau GIF.");
                }
                
                // Validasi ukuran file (misal: maks 2MB)
                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new Exception("Error: Ukuran file untuk $setting_name terlalu besar. Maksimal 2MB.");
                }

                // Buat nama file unik untuk menghindari tumpang tindih
                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $new_filename = $setting_name . '_' . uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $new_filename;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                // Pindahkan file ke folder tujuan
                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    // Update nama file di database
                    $stmt = $conn->prepare("UPDATE konfigurasi SET nilai_setting = ? WHERE nama_setting = ?");
                    $stmt->execute([$new_filename, $setting_name]);
                } else {
                    throw new Exception("Gagal memindahkan file yang di-upload untuk $setting_name.");
                }
            }
        }
        
        // Panggil fungsi untuk setiap input file gambar
        handle_image_upload('gambar_sejarah', 'gambar_sejarah', $conn, $upload_dir, $allowed_types);
        handle_image_upload('gambar_tradisi', 'gambar_tradisi', $conn, $upload_dir, $allowed_types);


        $conn->commit();
        $message = '<div class="alert success">Pengaturan berhasil disimpan.</div>';

    } catch (Exception $e) {
        $conn->rollBack();
        $message = '<div class="alert error">' . $e->getMessage() . '</div>';
    }
}

// Ambil semua data konfigurasi untuk ditampilkan di form
try {
    $stmt = $conn->query("SELECT nama_setting, nilai_setting FROM konfigurasi");
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    $settings = [];
    $message = '<div class="alert error">Gagal mengambil data pengaturan.</div>';
}
?>

<main class="content">
    <div class="content-header">
        <h1>Pengaturan Website</h1>
        <p>Kelola konten dinamis untuk berbagai halaman website dari satu tempat.</p>
    </div>

    <?php echo $message; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="card">
            
            <fieldset>
                <legend>Halaman Tentang</legend>
                
                <div class="form-group">
                    <label for="tentang_page_title">Judul Halaman Tentang</label>
                    <input type="text" id="tentang_page_title" name="tentang_page_title" value="<?php echo htmlspecialchars($settings['tentang_page_title'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="tentang_deskripsi_utama">Paragraf Utama Tentang RW 7</label>
                    <textarea id="tentang_deskripsi_utama" name="tentang_deskripsi_utama" rows="5"><?php echo htmlspecialchars($settings['tentang_deskripsi_utama'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="gambar_sejarah">Gambar Sejarah & Identitas</label>
                    <input type="file" id="gambar_sejarah" name="gambar_sejarah">
                    <small>Kosongkan jika tidak ingin mengubah gambar. Ukuran maks: 2MB.</small>
                    <?php if (!empty($settings['gambar_sejarah'])): ?>
                        <div class="image-preview">
                            <p><strong>Gambar Saat Ini:</strong></p>
                            <img src="../assets/images/about/<?php echo htmlspecialchars($settings['gambar_sejarah']); ?>" alt="Preview Gambar Sejarah" style="max-width: 200px; margin-top: 10px; border-radius: 8px;">
                        </div>
                    <?php endif; ?>
                </div>

                <hr>

                <div class="form-group">
                    <label for="tradisi_judul">Judul Tradisi & Budaya</label>
                    <input type="text" id="tradisi_judul" name="tradisi_judul" value="<?php echo htmlspecialchars($settings['tradisi_judul'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="tradisi_deskripsi">Deskripsi Tradisi & Budaya</label>
                    <textarea id="tradisi_deskripsi" name="tradisi_deskripsi" rows="5"><?php echo htmlspecialchars($settings['tradisi_deskripsi'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="gambar_tradisi">Gambar Tradisi & Budaya</label>
                    <input type="file" id="gambar_tradisi" name="gambar_tradisi">
                    <small>Kosongkan jika tidak ingin mengubah gambar. Ukuran maks: 2MB.</small>
                    <?php if (!empty($settings['gambar_tradisi'])): ?>
                        <div class="image-preview">
                            <p><strong>Gambar Saat Ini:</strong></p>
                            <img src="../assets/images/about/<?php echo htmlspecialchars($settings['gambar_tradisi']); ?>" alt="Preview Gambar Tradisi" style="max-width: 200px; margin-top: 10px; border-radius: 8px;">
                        </div>
                    <?php endif; ?>
                </div>

                <hr>
                
                <div class="form-group">
                    <label for="visi_text">Visi</label>
                    <textarea id="visi_text" name="visi_text" rows="3"><?php echo htmlspecialchars($settings['visi_text'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="misi_items">Misi (Satu Misi per baris)</label>
                    <textarea id="misi_items" name="misi_items" rows="5"><?php echo htmlspecialchars($settings['misi_items'] ?? ''); ?></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>Halaman Kontak & Footer</legend>
                <div class="form-group">
                    <label for="kontak_alamat">Alamat Lengkap</label>
                    <textarea id="kontak_alamat" name="kontak_alamat" rows="4" placeholder="Contoh: Jl. Pattimura Gg. VI, Kelurahan Temas..."><?php echo htmlspecialchars($settings['kontak_alamat'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="kontak_telepon_rw">Telepon Ketua RW</label>
                    <input type="text" id="kontak_telepon_rw" name="kontak_telepon_rw" value="<?php echo htmlspecialchars($settings['kontak_telepon_rw'] ?? ''); ?>" placeholder="Contoh: +62 851-0001-5490">
                </div>
                <div class="form-group">
                    <label for="kontak_telepon_sekretaris">Telepon Sekretaris</label>
                    <input type="text" id="kontak_telepon_sekretaris" name="kontak_telepon_sekretaris" value="<?php echo htmlspecialchars($settings['kontak_telepon_sekretaris'] ?? ''); ?>" placeholder="Contoh: +62 896-3306-0343">
                </div>
                <div class="form-group">
                    <label for="sosmed_facebook">Link Facebook</label>
                    <input type="url" id="sosmed_facebook" name="sosmed_facebook" value="<?php echo htmlspecialchars($settings['sosmed_facebook'] ?? ''); ?>" placeholder="https://facebook.com/namahalaman">
                </div>
                <div class="form-group">
                    <label for="sosmed_instagram">Link Instagram</label>
                    <input type="url" id="sosmed_instagram" name="sosmed_instagram" value="<?php echo htmlspecialchars($settings['sosmed_instagram'] ?? ''); ?>" placeholder="https://instagram.com/namaakun">
                </div>
                <div class="form-group">
                    <label for="sosmed_youtube">Link YouTube</label>
                    <input type="url" id="sosmed_youtube" name="sosmed_youtube" value="<?php echo htmlspecialchars($settings['sosmed_youtube'] ?? ''); ?>" placeholder="https://youtube.com/channel/namachannel">
                </div>
            </fieldset>

            <br>
            <button type="submit" class="btn">Simpan Semua Pengaturan</button>
        </div>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>