<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Fasilitas Baru";
$fasilitas = [
    'id' => null, 'nama' => '', 'kategori' => '', 
    'deskripsi' => '', 'status' => 'aktif'
];
$error = '';

// TK-15: Mode EDIT dengan penanganan ID tidak valid / tidak ditemukan
if (isset($_GET['id'])) {
    $id_param = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id_param || $id_param <= 0) {
        header("Location: fasilitas.php?msg=not_found");
        exit;
    }
    $page_title = "Edit Data Fasilitas";
    $stmt = $conn->prepare("SELECT * FROM fasilitas WHERE id = ?");
    $stmt->execute([$id_param]);
    $fasilitas = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$fasilitas) {
        header("Location: fasilitas.php?msg=not_found");
        exit;
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = "Token keamanan tidak valid atau telah kedaluwarsa.";
    }

    // TK-04: Trim dan pembanding === ''
    $id        = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $nama      = trim($_POST['nama'] ?? '');
    $kategori  = trim($_POST['kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status    = in_array($_POST['status'] ?? '', ['aktif', 'tidak aktif', 'perbaikan'], true) ? $_POST['status'] : 'aktif';

    $fasilitas['nama']      = $nama;
    $fasilitas['kategori']  = $kategori;
    $fasilitas['deskripsi'] = $deskripsi;
    $fasilitas['status']    = $status;

    if ($error === '') {
        if ($nama === '' || $kategori === '') {
            $error = "Nama Fasilitas dan Kategori wajib diisi.";
        } else {
            try {
                if ($id) {
                    $stmt = $conn->prepare("UPDATE fasilitas SET nama=?, kategori=?, deskripsi=?, status=? WHERE id=?");
                    $stmt->execute([$nama, $kategori, $deskripsi, $status, $id]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO fasilitas (nama, kategori, deskripsi, status) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$nama, $kategori, $deskripsi, $status]);
                }
                header("Location: fasilitas.php");
                exit;
            } catch (Throwable $e) {
                $error = "Terjadi kesalahan pada sistem saat menyimpan data.";
            }
        }
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
        <a href="fasilitas.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($fasilitas['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        
        <div class="form-group">
            <label for="nama">Nama Fasilitas <span style="color:#e74c3c">*</span></label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($fasilitas['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="kategori">Kategori <span style="color:#e74c3c">*</span></label>
            <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($fasilitas['kategori'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"><?php echo htmlspecialchars($fasilitas['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo (($fasilitas['status'] ?? '') === 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="tidak aktif" <?php echo (($fasilitas['status'] ?? '') === 'tidak aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                <option value="perbaikan" <?php echo (($fasilitas['status'] ?? '') === 'perbaikan') ? 'selected' : ''; ?>>Perbaikan</option>
            </select>
        </div>
        
        <button type="submit" class="btn"><?php echo (!empty($fasilitas['id'])) ? 'Simpan Perubahan' : 'Tambah Fasilitas'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>