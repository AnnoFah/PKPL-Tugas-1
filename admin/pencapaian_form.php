<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/validation.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Pencapaian Baru";
$pencapaian = ['id' => null, 'icon' => '', 'judul_pencapaian' => '', 'keterangan' => '', 'tahun' => date('Y'), 'urutan_tampilan' => 10];
$error = '';

// TK-15: Mode EDIT dengan penanganan ID tidak ditemukan tanpa warning
if (isset($_GET['id'])) {
    $id_param = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id_param || $id_param <= 0) {
        header("Location: pencapaian.php?msg=not_found");
        exit;
    }
    $page_title = "Edit Pencapaian";
    $stmt = $conn->prepare("SELECT * FROM pencapaian WHERE id = ?");
    $stmt->execute([$id_param]);
    $pencapaian = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$pencapaian) {
        header("Location: pencapaian.php?msg=not_found");
        exit;
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = "Token keamanan tidak valid atau telah kedaluwarsa.";
    }

    $id               = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $icon             = trim($_POST['icon'] ?? '');
    $judul_pencapaian = trim($_POST['judul_pencapaian'] ?? '');
    $keterangan       = trim($_POST['keterangan'] ?? '');
    $tahun_raw        = trim((string)($_POST['tahun'] ?? ''));
    $urutan_raw       = trim((string)($_POST['urutan_tampilan'] ?? '10'));

    $pencapaian['icon']             = $icon;
    $pencapaian['judul_pencapaian'] = $judul_pencapaian;
    $pencapaian['keterangan']       = $keterangan;
    $pencapaian['tahun']            = $tahun_raw;
    $pencapaian['urutan_tampilan']  = $urutan_raw;

    // TCON-42, REQ-017: Validasi numerik tidak negatif
    if ($error === '') {
        if ($tahun_raw !== '' && !is_non_negative_integer($tahun_raw)) {
            $error = "Tahun harus berupa bilangan bulat tidak negatif.";
        } elseif ($urutan_raw !== '' && !is_non_negative_integer($urutan_raw)) {
            $error = "Urutan tampilan harus berupa bilangan bulat tidak negatif.";
        }
    }

    // TK-04: Validasi judul wajib diisi
    if ($error === '') {
        if ($judul_pencapaian === '') {
            $error = "Judul Pencapaian wajib diisi.";
        } else {
            try {
                $tahun_val  = ($tahun_raw !== '') ? (int)$tahun_raw : null;
                $urutan_val = (int)$urutan_raw;

                if ($id) {
                    $stmt = $conn->prepare("UPDATE pencapaian SET icon=?, judul_pencapaian=?, keterangan=?, tahun=?, urutan_tampilan=? WHERE id=?");
                    $stmt->execute([$icon, $judul_pencapaian, $keterangan, $tahun_val, $urutan_val, $id]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO pencapaian (icon, judul_pencapaian, keterangan, tahun, urutan_tampilan) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$icon, $judul_pencapaian, $keterangan, $tahun_val, $urutan_val]);
                }
                header("Location: pencapaian.php");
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
        <a href="pencapaian.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($pencapaian['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        
        <div class="form-group">
            <label for="judul_pencapaian">Judul Pencapaian <span style="color:#e74c3c">*</span></label>
            <input type="text" id="judul_pencapaian" name="judul_pencapaian" value="<?php echo htmlspecialchars($pencapaian['judul_pencapaian'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="tahun">Tahun</label>
            <input type="number" id="tahun" name="tahun" min="0" value="<?php echo htmlspecialchars((string)($pencapaian['tahun'] ?? date('Y')), ENT_QUOTES, 'UTF-8'); ?>">
            <small>Bilangan bulat tidak negatif.</small>
        </div>

        <div class="form-group">
            <label for="icon">Icon (Emoji atau Teks Singkat)</label>
            <input type="text" id="icon" name="icon" value="<?php echo htmlspecialchars($pencapaian['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 🏆, 🥇, atau ⭐">
        </div>

        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" min="0" value="<?php echo htmlspecialchars((string)($pencapaian['urutan_tampilan'] ?? '10'), ENT_QUOTES, 'UTF-8'); ?>">
            <small>Bilangan bulat tidak negatif.</small>
        </div>
        
        <div class="form-group">
            <label for="keterangan">Keterangan / Deskripsi</label>
            <textarea id="keterangan" name="keterangan" rows="4"><?php echo htmlspecialchars($pencapaian['keterangan'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        
        <button type="submit" class="btn"><?php echo (!empty($pencapaian['id'])) ? 'Simpan Perubahan' : 'Tambah Pencapaian'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>