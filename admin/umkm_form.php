<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah UMKM Baru";
$umkm = [
    'id' => null, 'nama_usaha' => '', 'deskripsi' => '', 'kategori' => 'kuliner',
    'pemilik' => '', 'alamat' => '', 'kontak' => '', 'email' => '', 'status' => 'aktif', 'gambar' => ''
];
$error = '';
$valid_kategori = ['kuliner', 'kerajinan', 'hiburan', 'jasa', 'toko'];

// Mode EDIT (TK-15: redirect jika id tidak ditemukan)
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        header("Location: umkm.php?msg=not_found");
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM umkm WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            header("Location: umkm.php?msg=not_found");
            exit;
        }
        $umkm = $data;
        $page_title = "Edit Data UMKM";
    } catch (Throwable $e) {
        header("Location: umkm.php?msg=error");
        exit;
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TK-14: CSRF
    if (!csrf_verify()) {
        $error = "Token keamanan tidak valid atau telah kedaluwarsa.";
    }

    // TK-04 & TK-09: Ambil dan trim input
    $id          = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $nama_usaha  = trim($_POST['nama_usaha'] ?? '');
    $deskripsi   = trim($_POST['deskripsi'] ?? '');
    $kategori    = trim($_POST['kategori'] ?? '');
    $pemilik     = trim($_POST['pemilik'] ?? '');
    $alamat      = trim($_POST['alamat'] ?? '');
    $kontak      = trim($_POST['kontak'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $status      = in_array($_POST['status'] ?? '', ['aktif', 'nonaktif']) ? $_POST['status'] : 'aktif';
    $gambar_lama = trim($_POST['gambar_lama'] ?? '');
    $nama_gambar = $gambar_lama;
    $uploaded_new = false;
    $upload_dir  = '../assets/images/umkm/';

    // Pertahankan nilai form jika validasi gagal
    $umkm['id']         = $id;
    $umkm['nama_usaha'] = $nama_usaha;
    $umkm['deskripsi']  = $deskripsi;
    $umkm['kategori']   = $kategori;
    $umkm['pemilik']    = $pemilik;
    $umkm['alamat']     = $alamat;
    $umkm['kontak']     = $kontak;
    $umkm['email']      = $email;
    $umkm['status']     = $status;
    $umkm['gambar']     = $gambar_lama;

    // Logika upload gambar (TK-02, TK-09, BVA & EP)
    if ($error === '' && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['gambar']['error'] === UPLOAD_ERR_INI_SIZE || $_FILES['gambar']['error'] === UPLOAD_ERR_FORM_SIZE) {
            $error = "Ukuran file terlalu besar. Maksimal 2MB.";
        } elseif ($_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $file_tmp_path = $_FILES['gambar']['tmp_name'];
            $file_name     = $_FILES['gambar']['name'];
            $file_size     = $_FILES['gambar']['size'];
            $file_ext      = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $allowed_ext   = ['jpg', 'jpeg', 'png'];

            if (!in_array($file_ext, $allowed_ext)) {
                $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
            } elseif ($file_size >= 2000000) { // Maksimal 1.999.999 byte (BVA / EP)
                $error = "Ukuran file terlalu besar. Maksimal 2MB.";
            } else {
                // Validasi MIME nyata menggunakan finfo & getimagesize
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = $finfo->file($file_tmp_path);
                $allowed_mimes = ['image/jpeg', 'image/png'];

                if (!in_array($mime, $allowed_mimes) || @getimagesize($file_tmp_path) === false) {
                    $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
                } else {
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    $nama_gambar_baru = uniqid('umkm_', true) . '.' . $file_ext;
                    $dest_path = $upload_dir . $nama_gambar_baru;

                    if (move_uploaded_file($file_tmp_path, $dest_path)) {
                        $nama_gambar = $nama_gambar_baru;
                        $uploaded_new = true;
                    } else {
                        $error = "Gagal memindahkan file gambar.";
                    }
                }
            }
        } else {
            $error = "Gagal mengunggah file gambar.";
        }
    }

    // Validasi field teks server-side (TK-04, TK-09, BVA & EP)
    if ($error === '') {
        if ($nama_usaha === '' || $kategori === '') {
            $error = "Nama Usaha dan Kategori wajib diisi.";
        } elseif (mb_strlen($nama_usaha, 'UTF-8') > 100) {
            $error = "Nama Usaha maksimal 100 karakter.";
        } elseif (!in_array($kategori, $valid_kategori)) {
            $error = "Kategori tidak valid.";
        } elseif ($kontak !== '' && mb_strlen($kontak, 'UTF-8') > 20) {
            $error = "Kontak maksimal 20 karakter.";
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid.";
        }
    }

    // Jika terjadi error pada validasi teks namun file baru sudah terlanjur dipindahkan, hapus file baru tersebut
    if ($error !== '' && $uploaded_new && file_exists($upload_dir . $nama_gambar)) {
        @unlink($upload_dir . $nama_gambar);
        $nama_gambar = $gambar_lama;
    }

    // TK-02: Simpan HANYA jika $error kosong
    if ($error === '') {
        try {
            if ($id) {
                // UPDATE
                $stmt = $conn->prepare("UPDATE umkm SET nama_usaha=?, deskripsi=?, kategori=?, pemilik=?, alamat=?, kontak=?, email=?, status=?, gambar=? WHERE id=?");
                $stmt->execute([$nama_usaha, $deskripsi, $kategori, $pemilik, $alamat, $kontak, $email, $status, $nama_gambar, $id]);

                // Hapus gambar lama jika berhasil diganti
                if ($uploaded_new && $gambar_lama !== '' && file_exists($upload_dir . basename($gambar_lama))) {
                    @unlink($upload_dir . basename($gambar_lama));
                }
            } else {
                // INSERT
                $stmt = $conn->prepare("INSERT INTO umkm (nama_usaha, deskripsi, kategori, pemilik, alamat, kontak, email, status, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nama_usaha, $deskripsi, $kategori, $pemilik, $alamat, $kontak, $email, $status, $nama_gambar]);
            }
            header("Location: umkm.php");
            exit;
        } catch (Throwable $e) {
            // Hapus file baru jika simpan database gagal
            if ($uploaded_new && file_exists($upload_dir . $nama_gambar)) {
                @unlink($upload_dir . $nama_gambar);
            }
            $error = "Terjadi kesalahan sistem saat menyimpan data UMKM.";
        }
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
        <a href="umkm.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($umkm['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($umkm['gambar'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        
        <div class="form-group">
            <label for="nama_usaha">Nama Usaha <span style="color:#e74c3c">*</span></label>
            <input type="text" id="nama_usaha" name="nama_usaha" maxlength="100" value="<?php echo htmlspecialchars($umkm['nama_usaha'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="pemilik">Nama Pemilik</label>
            <input type="text" id="pemilik" name="pemilik" value="<?php echo htmlspecialchars($umkm['pemilik'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Usaha</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"><?php echo htmlspecialchars($umkm['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="form-group">
            <label>Gambar Usaha</label>
            <?php if (!empty($umkm['gambar'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/images/umkm/<?php echo htmlspecialchars($umkm['gambar'], ENT_QUOTES, 'UTF-8'); ?>" alt="Gambar saat ini" style="max-width: 200px; border-radius: 5px;">
                </div>
            <?php endif; ?>
            <div class="file-upload-wrapper">
                <input type="file" id="gambar" name="gambar" class="file-input">
                <label for="gambar" class="file-label">
                    <span class="file-button">Pilih File</span>
                    <span class="file-name">Belum ada file yang dipilih</span>
                </label>
            </div>
            <small>Kosongkan jika tidak ingin mengubah gambar. Maks: 2MB. Tipe: JPG, JPEG, PNG.</small>
        </div>
        
        <div class="form-group">
            <label for="kategori">Kategori <span style="color:#e74c3c">*</span></label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="kuliner" <?php echo (($umkm['kategori'] ?? '') === 'kuliner') ? 'selected' : ''; ?>>Kuliner</option>
                <option value="kerajinan" <?php echo (($umkm['kategori'] ?? '') === 'kerajinan') ? 'selected' : ''; ?>>Kerajinan</option>
                <option value="hiburan" <?php echo (($umkm['kategori'] ?? '') === 'hiburan') ? 'selected' : ''; ?>>Hiburan</option>
                <option value="jasa" <?php echo (($umkm['kategori'] ?? '') === 'jasa') ? 'selected' : ''; ?>>Jasa</option>
                <option value="toko" <?php echo (($umkm['kategori'] ?? '') === 'toko') ? 'selected' : ''; ?>>Toko</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($umkm['alamat'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="form-group">
            <label for="kontak">Nomor Kontak (WhatsApp)</label>
            <input type="text" id="kontak" name="kontak" maxlength="20" value="<?php echo htmlspecialchars($umkm['kontak'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($umkm['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo (($umkm['status'] ?? '') === 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="nonaktif" <?php echo (($umkm['status'] ?? '') === 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
            </select>
        </div>
        
        <button type="submit" class="btn"><?php echo (!empty($umkm['id'])) ? 'Simpan Perubahan' : 'Tambah UMKM'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>