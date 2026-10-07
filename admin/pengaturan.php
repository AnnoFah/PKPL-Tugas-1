<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once 'templates/header.php';

$database = new Database();
$conn = $database->connect();
$message = '';

// TK-08: Whitelist nama_setting yang diizinkan untuk di-update
$allowed_settings = [
    'tentang_page_title',
    'tentang_page_description',
    'tentang_deskripsi_utama',
    'tradisi_judul',
    'tradisi_deskripsi',
    'visi_text',
    'misi_items',
    'kontak_alamat',
    'kontak_telepon_rw',
    'kontak_telepon_sekretaris',
    'sosmed_facebook',
    'sosmed_instagram',
    'sosmed_youtube',
];

// Proses saat form disimpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TK-14: Verifikasi CSRF token
    if (!csrf_verify()) {
        $message = '<div class="alert error">Token keamanan tidak valid atau telah kedaluwarsa.</div>';
    } else {
        try {
            $conn->beginTransaction();

            // 1. Proses update hanya untuk field teks yang ada di whitelist (TK-08)
            $update_stmt = $conn->prepare("UPDATE konfigurasi SET nilai_setting = ? WHERE nama_setting = ?");
            foreach ($allowed_settings as $key) {
                if (isset($_POST[$key])) {
                    $val = trim((string)$_POST[$key]);
                    $update_stmt->execute([$val, $key]);
                }
            }
            
            // 2. Proses upload gambar dengan keamanan ketat (TK-07, REQ-023, TCON-50..51)
            $upload_dir = '../assets/images/about/';

            function handle_image_upload($file_input_name, $setting_name, $conn, $upload_dir) {
                if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] === UPLOAD_ERR_OK) {
                    $file      = $_FILES[$file_input_name];
                    $tmp_path  = $file['tmp_name'];
                    $file_size = (int)$file['size'];
                    $file_ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                    // TK-07: Whitelist ekstensi (jpeg/png/gif)
                    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
                    if (!in_array($file_ext, $allowed_exts, true)) {
                        throw new Exception("Tipe file untuk $setting_name tidak diizinkan. Harap upload JPG, JPEG, PNG, atau GIF.");
                    }

                    // TK-07: Validasi MIME riil via finfo & getimagesize (bukan $_FILES['type'])
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $real_mime = $finfo->file($tmp_path);
                    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!in_array($real_mime, $allowed_mimes, true) || @getimagesize($tmp_path) === false) {
                        throw new Exception("File yang diunggah untuk $setting_name bukan file gambar yang valid.");
                    }

                    // TK-07 / TCON-51: Batas ukuran 2 MB (maksimal 2.000.000 byte)
                    if ($file_size >= 2000000) {
                        throw new Exception("Ukuran file untuk $setting_name terlalu besar. Maksimal 2MB.");
                    }

                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    // Cari file lama untuk dihapus
                    $old_stmt = $conn->prepare("SELECT nilai_setting FROM konfigurasi WHERE nama_setting = ? LIMIT 1");
                    $old_stmt->execute([$setting_name]);
                    $old_file = $old_stmt->fetchColumn();

                    // Buat nama acak untuk mencegah penimpaan & eksekusi berbahaya
                    $new_filename = $setting_name . '_' . bin2hex(random_bytes(8)) . '.' . $file_ext;
                    $target_path  = $upload_dir . $new_filename;

                    if (move_uploaded_file($tmp_path, $target_path)) {
                        $stmt = $conn->prepare("UPDATE konfigurasi SET nilai_setting = ? WHERE nama_setting = ?");
                        $stmt->execute([$new_filename, $setting_name]);

                        // Hapus file lama jika ada
                        if ($old_file && file_exists($upload_dir . basename($old_file))) {
                            @unlink($upload_dir . basename($old_file));
                        }
                    } else {
                        throw new Exception("Gagal memindahkan file yang di-upload untuk $setting_name.");
                    }
                }
            }
            
            // Panggil fungsi untuk setiap input file gambar
            handle_image_upload('gambar_sejarah', 'gambar_sejarah', $conn, $upload_dir);
            handle_image_upload('gambar_tradisi', 'gambar_tradisi', $conn, $upload_dir);

            $conn->commit();
            $message = '<div class="alert success">Pengaturan berhasil disimpan.</div>';

        } catch (Exception $e) {
            $conn->rollBack();
            $message = '<div class="alert error">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>';
        }
    }
}

// Ambil semua data konfigurasi untuk ditampilkan di form
try {
    $stmt = $conn->query("SELECT nama_setting, nilai_setting FROM konfigurasi");
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (Throwable $e) {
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
        <?php echo csrf_field(); ?>
        <div class="card">
            
            <fieldset>
                <legend>Halaman Tentang</legend>
                
                <div class="form-group">
                    <label for="tentang_page_title">Judul Halaman Tentang</label>
                    <input type="text" id="tentang_page_title" name="tentang_page_title" value="<?php echo htmlspecialchars($settings['tentang_page_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="tentang_deskripsi_utama">Paragraf Utama Tentang RW 7</label>
                    <textarea id="tentang_deskripsi_utama" name="tentang_deskripsi_utama" rows="5"><?php echo htmlspecialchars($settings['tentang_deskripsi_utama'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="gambar_sejarah">Gambar Sejarah & Identitas</label>
                    <input type="file" id="gambar_sejarah" name="gambar_sejarah">
                    <small>Kosongkan jika tidak ingin mengubah gambar. Ukuran maks: 2MB. Format: JPG, PNG, GIF.</small>
                    <?php if (!empty($settings['gambar_sejarah'])): ?>
                        <div class="image-preview">
                            <p><strong>Gambar Saat Ini:</strong></p>
                            <img src="../assets/images/about/<?php echo htmlspecialchars($settings['gambar_sejarah'], ENT_QUOTES, 'UTF-8'); ?>" alt="Preview Gambar Sejarah" style="max-width: 200px; margin-top: 10px; border-radius: 8px;">
                        </div>
                    <?php endif; ?>
                </div>

                <hr>

                <div class="form-group">
                    <label for="tradisi_judul">Judul Tradisi & Budaya</label>
                    <input type="text" id="tradisi_judul" name="tradisi_judul" value="<?php echo htmlspecialchars($settings['tradisi_judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label for="tradisi_deskripsi">Deskripsi Tradisi & Budaya</label>
                    <textarea id="tradisi_deskripsi" name="tradisi_deskripsi" rows="5"><?php echo htmlspecialchars($settings['tradisi_deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="gambar_tradisi">Gambar Tradisi & Budaya</label>
                    <input type="file" id="gambar_tradisi" name="gambar_tradisi">
                    <small>Kosongkan jika tidak ingin mengubah gambar. Ukuran maks: 2MB. Format: JPG, PNG, GIF.</small>
                    <?php if (!empty($settings['gambar_tradisi'])): ?>
                        <div class="image-preview">
                            <p><strong>Gambar Saat Ini:</strong></p>
                            <img src="../assets/images/about/<?php echo htmlspecialchars($settings['gambar_tradisi'], ENT_QUOTES, 'UTF-8'); ?>" alt="Preview Gambar Tradisi" style="max-width: 200px; margin-top: 10px; border-radius: 8px;">
                        </div>
                    <?php endif; ?>
                </div>

                <hr>
                
                <div class="form-group">
                    <label for="visi_text">Visi</label>
                    <textarea id="visi_text" name="visi_text" rows="3"><?php echo htmlspecialchars($settings['visi_text'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="misi_items">Misi (Satu Misi per baris)</label>
                    <textarea id="misi_items" name="misi_items" rows="5"><?php echo htmlspecialchars($settings['misi_items'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>Halaman Kontak & Footer</legend>
                <div class="form-group">
                    <label for="kontak_alamat">Alamat Lengkap</label>
                    <textarea id="kontak_alamat" name="kontak_alamat" rows="4" placeholder="Contoh: Jl. Pattimura Gg. VI, Kelurahan Temas..."><?php echo htmlspecialchars($settings['kontak_alamat'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="kontak_telepon_rw">Telepon Ketua RW</label>
                    <input type="text" id="kontak_telepon_rw" name="kontak_telepon_rw" value="<?php echo htmlspecialchars($settings['kontak_telepon_rw'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: +62 851-0001-5490">
                </div>
                <div class="form-group">
                    <label for="kontak_telepon_sekretaris">Telepon Sekretaris</label>
                    <input type="text" id="kontak_telepon_sekretaris" name="kontak_telepon_sekretaris" value="<?php echo htmlspecialchars($settings['kontak_telepon_sekretaris'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: +62 896-3306-0343">
                </div>
                <div class="form-group">
                    <label for="sosmed_facebook">Link Facebook</label>
                    <input type="url" id="sosmed_facebook" name="sosmed_facebook" value="<?php echo htmlspecialchars($settings['sosmed_facebook'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://facebook.com/namahalaman">
                </div>
                <div class="form-group">
                    <label for="sosmed_instagram">Link Instagram</label>
                    <input type="url" id="sosmed_instagram" name="sosmed_instagram" value="<?php echo htmlspecialchars($settings['sosmed_instagram'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://instagram.com/namaakun">
                </div>
                <div class="form-group">
                    <label for="sosmed_youtube">Link YouTube</label>
                    <input type="url" id="sosmed_youtube" name="sosmed_youtube" value="<?php echo htmlspecialchars($settings['sosmed_youtube'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="https://youtube.com/channel/namachannel">
                </div>
            </fieldset>

            <br>
            <button type="submit" class="btn">Simpan Semua Pengaturan</button>
        </div>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>