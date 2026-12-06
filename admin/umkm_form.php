<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/validation.php';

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

    $id          = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $deskripsi   = trim($_POST['deskripsi'] ?? '');
    $gambar_lama = trim($_POST['gambar_lama'] ?? '');
    $nama_gambar = $gambar_lama;
    $uploaded_new = false;
    $upload_dir  = '../assets/images/umkm/';

    // Validasi input via modul validasi Fase 4 (BVA & EP)
    $file_upload = isset($_FILES['gambar']) ? $_FILES['gambar'] : null;
    $validation  = validate_umkm_form($_POST, $file_upload);

    if ($error === '' && !$validation['valid']) {
        $error = $validation['error'];
    }

    $valid_data = $validation['data'];
    $nama_usaha = $valid_data['nama_usaha'];
    $kategori   = $valid_data['kategori'];
    $pemilik    = $valid_data['pemilik'];
    $alamat     = $valid_data['alamat'];
    $kontak     = $valid_data['kontak'];
    $email      = $valid_data['email'];
    $status     = $valid_data['status'];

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

    // Proses pemindahan file fisik gambar jika lolos validasi BVA/EP
    if ($error === '' && $file_upload !== null && ($file_upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $file_tmp_path = $file_upload['tmp_name'];
        $file_ext      = strtolower(pathinfo($file_upload['name'], PATHINFO_EXTENSION));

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
                <div class="image-preview" style="margin-bottom: 12px; display: inline-block;">
                    <p style="margin: 0 0 6px 0; font-weight: 600; color: #059669; font-size: 0.85rem;">
                        ✓ Gambar Saat Ini Tersimpan:
                    </p>
                    <img src="../assets/images/umkm/<?php echo htmlspecialchars($umkm['gambar'], ENT_QUOTES, 'UTF-8'); ?>" 
                         alt="Gambar <?php echo htmlspecialchars($umkm['nama_usaha'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" 
                         style="max-width: 220px; max-height: 160px; object-fit: contain; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; padding: 4px; display: block; margin-bottom: 6px;">
                    <p style="margin: 0; font-weight: normal; font-size: 0.8rem; color: #64748b;">
                        Nama File: <strong><?php echo htmlspecialchars($umkm['gambar'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    </p>
                </div>
            <?php endif; ?>
            <div class="file-upload-wrapper">
                <input type="file" id="gambar" name="gambar" class="file-input" accept=".jpg,.jpeg,.png">
                <label for="gambar" class="file-label">
                    <span class="file-button"><?php echo !empty($umkm['gambar']) ? 'Ganti File' : 'Pilih File'; ?></span>
                    <span class="file-name"><?php echo !empty($umkm['gambar']) ? 'Pilih file baru jika ingin mengganti gambar' : 'Belum ada file yang dipilih'; ?></span>
                </label>
            </div>
            <small style="display: block; margin-top: 5px; color: #64748b;">
                <?php if (!empty($umkm['gambar'])): ?>
                    Kosongkan input file jika tidak ingin mengubah gambar yang sudah tersimpan. Maks: 2MB. Tipe: JPG, JPEG, PNG.
                <?php else: ?>
                    Maksimal ukuran file: 2MB. Format yang didukung: JPG, JPEG, PNG.
                <?php endif; ?>
            </small>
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
            <input type="text" id="kontak" name="kontak" value="<?php echo htmlspecialchars($umkm['kontak'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 081234567890">
            <small style="color: #64748b; font-size: 0.8rem; display: block; margin-top: 4px;">Maksimal 20 digit angka (0-9). Jika melebihi batas atau memasukkan huruf/simbol, sistem akan menolak saat disimpan.</small>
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