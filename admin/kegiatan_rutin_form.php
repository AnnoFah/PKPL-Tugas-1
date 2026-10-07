<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/validation.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Kegiatan Baru";
$kegiatan = ['id' => null, 'icon' => '', 'nama_kegiatan' => '', 'urutan_tampilan' => 10];
$error = '';

// TK-15: Mode EDIT dengan penanganan ID tidak ditemukan tanpa warning
if (isset($_GET['id'])) {
    $id_param = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id_param || $id_param <= 0) {
        header("Location: kegiatan_rutin.php?msg=not_found");
        exit;
    }
    $page_title = "Edit Kegiatan Rutin";
    $stmt = $conn->prepare("SELECT * FROM kegiatan_rutin WHERE id = ?");
    $stmt->execute([$id_param]);
    $kegiatan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$kegiatan) {
        header("Location: kegiatan_rutin.php?msg=not_found");
        exit;
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = "Token keamanan tidak valid atau telah kedaluwarsa.";
    }

    $id            = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $icon          = trim($_POST['icon'] ?? '');
    $nama_kegiatan = trim($_POST['nama_kegiatan'] ?? '');
    $urutan_raw    = trim((string)($_POST['urutan_tampilan'] ?? '10'));

    $kegiatan['icon']            = $icon;
    $kegiatan['nama_kegiatan']   = $nama_kegiatan;
    $kegiatan['urutan_tampilan'] = $urutan_raw;

    if ($error === '') {
        if ($urutan_raw !== '' && !is_non_negative_integer($urutan_raw)) {
            $error = "Urutan tampilan harus berupa bilangan bulat tidak negatif.";
        } elseif ($nama_kegiatan === '') {
            $error = "Nama Kegiatan wajib diisi.";
        } else {
            try {
                $urutan_val = (int)$urutan_raw;
                if ($id) {
                    $stmt = $conn->prepare("UPDATE kegiatan_rutin SET icon=?, nama_kegiatan=?, urutan_tampilan=? WHERE id=?");
                    $stmt->execute([$icon, $nama_kegiatan, $urutan_val, $id]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO kegiatan_rutin (icon, nama_kegiatan, urutan_tampilan) VALUES (?, ?, ?)");
                    $stmt->execute([$icon, $nama_kegiatan, $urutan_val]);
                }
                header("Location: kegiatan_rutin.php");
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
        <a href="kegiatan_rutin.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($kegiatan['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        
        <div class="form-group">
            <label for="nama_kegiatan">Nama Kegiatan <span style="color:#e74c3c">*</span></label>
            <input type="text" id="nama_kegiatan" name="nama_kegiatan" value="<?php echo htmlspecialchars($kegiatan['nama_kegiatan'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="icon">Icon (Emoji atau Teks Singkat)</label>
            <input type="text" id="icon" name="icon" value="<?php echo htmlspecialchars($kegiatan['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 🧹, ⚽, atau 🕌">
        </div>

        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" min="0" value="<?php echo htmlspecialchars((string)($kegiatan['urutan_tampilan'] ?? '10'), ENT_QUOTES, 'UTF-8'); ?>">
            <small>Bilangan bulat tidak negatif.</small>
        </div>
        
        <button type="submit" class="btn"><?php echo (!empty($kegiatan['id'])) ? 'Simpan Perubahan' : 'Tambah Kegiatan'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>