<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Berita Baru";
$berita = [
    'id' => null, 'judul' => '', 'konten' => '', 'excerpt' => '', 
    'kategori' => '', 'penulis' => '', 'status' => 'draft', 'gambar' => ''
];
$error = '';

// TK-15: Mode EDIT dengan penanganan ID tidak ditemukan tanpa warning
if (isset($_GET['id'])) {
    $id_param = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id_param || $id_param <= 0) {
        header("Location: berita.php?msg=not_found");
        exit;
    }
    $page_title = "Edit Berita";
    $stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->execute([$id_param]);
    $berita = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$berita) {
        header("Location: berita.php?msg=not_found");
        exit;
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TK-14: Verifikasi CSRF
    if (!csrf_verify()) {
        $error = "Token keamanan tidak valid atau telah kedaluwarsa.";
    }

    // TK-04: Ambil dan trim seluruh input (pembanding === '')
    $id          = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $judul       = trim($_POST['judul'] ?? '');
    $konten      = trim($_POST['konten'] ?? '');
    $excerpt     = trim($_POST['excerpt'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $penulis     = trim($_POST['penulis'] ?? '');
    $status      = in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'draft';
    $slug        = generate_slug($judul);
    $gambar_lama = trim($_POST['gambar_lama'] ?? '');
    $nama_gambar = $gambar_lama;

    // Pertahankan nilai form saat error
    $berita['judul']    = $judul;
    $berita['konten']   = $konten;
    $berita['excerpt']  = $excerpt;
    $berita['kategori'] = $kategori;
    $berita['penulis']  = $penulis;
    $berita['status']   = $status;

    // --- LOGIKA UPLOAD GAMBAR BARU ---
    if ($error === '' && isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['gambar']['tmp_name'];
        $file_name     = $_FILES['gambar']['name'];
        $file_size     = $_FILES['gambar']['size'];
        $file_ext      = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $upload_dir  = '../assets/images/news/';

        if (in_array($file_ext, $allowed_ext)) {
            // Validasi MIME nyata menggunakan finfo / getimagesize
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file_tmp_path);
            $allowed_mimes = ['image/jpeg', 'image/png'];

            if (!in_array($mime, $allowed_mimes) || @getimagesize($file_tmp_path) === false) {
                $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
            } elseif ($file_size >= 2000000) { // Batas 2MB (REQ-009, TC-FN-23)
                $error = "Ukuran file terlalu besar. Maksimal 2MB.";
            } else {
                $nama_gambar = uniqid('berita_', true) . '.' . $file_ext;
                $dest_path   = $upload_dir . $nama_gambar;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file_tmp_path, $dest_path)) {
                    // Jika upload berhasil & mode edit, hapus gambar lama (TK-05)
                    if ($id && $gambar_lama !== '' && file_exists($upload_dir . basename($gambar_lama))) {
                        @unlink($upload_dir . basename($gambar_lama));
                    }
                } else {
                    $error = "Gagal memindahkan file gambar.";
                }
            }
        } else {
            $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
        }
    }

    // Validasi field wajib
    if ($error === '') {
        if ($judul === '' || $konten === '') {
            $error = "Judul dan Konten wajib diisi.";
        } else {
            if ($excerpt === '') {
                $excerpt = get_excerpt($konten, 150);
            }

            try {
                if ($id) {
                    $stmt = $conn->prepare("UPDATE berita SET judul=?, slug=?, konten=?, excerpt=?, kategori=?, penulis=?, status=?, gambar=? WHERE id=?");
                    $stmt->execute([$judul, $slug, $konten, $excerpt, $kategori, $penulis, $status, $nama_gambar, $id]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO berita (judul, slug, konten, excerpt, kategori, penulis, status, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$judul, $slug, $konten, $excerpt, $kategori, $penulis, $status, $nama_gambar]);
                }
                header("Location: berita.php");
                exit;
            } catch (PDOException $e) {
                // TK-03: Tangkap duplikasi slug (SQLSTATE 23000 / error 1062) tanpa error fatal
                if ($e->getCode() == 23000 || strpos($e->getMessage(), '1062') !== false) {
                    $error = "Judul berita sudah digunakan, silakan gunakan judul lain.";
                } else {
                    $error = "Terjadi kesalahan pada sistem saat menyimpan berita.";
                }
            }
        }
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
        <a href="berita.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($berita['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($berita['gambar'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        
        <div class="form-group">
            <label for="judul">Judul Berita <span style="color:#e74c3c">*</span></label>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($berita['judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="konten">Konten Lengkap <span style="color:#e74c3c">*</span></label>
            <textarea id="konten" name="konten" rows="10" required><?php echo htmlspecialchars($berita['konten'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="excerpt">Ringkasan (Excerpt)</label>
            <textarea id="excerpt" name="excerpt" rows="3"><?php echo htmlspecialchars($berita['excerpt'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar Utama</label>
            <?php if (!empty($berita['gambar'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/images/news/<?php echo htmlspecialchars($berita['gambar'], ENT_QUOTES, 'UTF-8'); ?>" alt="Gambar saat ini" style="max-width: 200px; border-radius: 5px;">
                    <p><small>Gambar saat ini: <?php echo htmlspecialchars($berita['gambar'], ENT_QUOTES, 'UTF-8'); ?></small></p>
                </div>
            <?php endif; ?>
            <input type="file" id="gambar" name="gambar">
            <small>Kosongkan jika tidak ingin mengubah gambar. Maks: 2MB. Tipe: JPG, JPEG, PNG.</small>
        </div>
        
        <div class="form-group">
            <label for="kategori">Kategori <span style="color:#e74c3c">*</span></label>
            <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($berita['kategori'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="penulis">Penulis <span style="color:#e74c3c">*</span></label>
            <input type="text" id="penulis" name="penulis" value="<?php echo htmlspecialchars($berita['penulis'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="draft" <?php echo (($berita['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                <option value="published" <?php echo (($berita['status'] ?? '') === 'published') ? 'selected' : ''; ?>>Published</option>
            </select>
        </div>
        
        <button type="submit" class="btn"><?php echo (!empty($berita['id'])) ? 'Simpan Perubahan' : 'Tambah Berita'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>