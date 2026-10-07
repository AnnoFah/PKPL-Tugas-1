<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Keunggulan Baru";
$keunggulan = ['id' => null, 'icon' => '', 'judul' => '', 'deskripsi' => '', 'urutan_tampilan' => 10];
$error = '';

// Cek jika mode EDIT (TK-15)
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        header('Location: keunggulan.php?msg=not_found');
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM keunggulan WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            header('Location: keunggulan.php?msg=not_found');
            exit;
        }
        $keunggulan = $data;
        $page_title = "Edit Keunggulan";
    } catch (Throwable $e) {
        header('Location: keunggulan.php?msg=error');
        exit;
    }
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = "Token keamanan tidak valid. Silakan coba lagi.";
    } else {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $icon = trim($_POST['icon'] ?? '');
        $judul = trim($_POST['judul'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $urutan_raw = trim($_POST['urutan_tampilan'] ?? '0');
        $urutan_tampilan = filter_var($urutan_raw, FILTER_VALIDATE_INT);
        if ($urutan_tampilan === false || $urutan_tampilan < 0) {
            $urutan_tampilan = 0;
        }

        // TK-04: pembanding === ''
        if ($judul === '' || $deskripsi === '') {
            $error = "Judul dan Deskripsi wajib diisi.";
        } else {
            try {
                if ($id && $id > 0) {
                    $stmt = $conn->prepare("UPDATE keunggulan SET icon=?, judul=?, deskripsi=?, urutan_tampilan=? WHERE id=?");
                    $stmt->execute([$icon, $judul, $deskripsi, $urutan_tampilan, $id]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO keunggulan (icon, judul, deskripsi, urutan_tampilan) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$icon, $judul, $deskripsi, $urutan_tampilan]);
                }
                header("Location: keunggulan.php");
                exit;
            } catch (Throwable $e) {
                $error = "Terjadi kesalahan sistem saat menyimpan data.";
            }
        }
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
        <a href="keunggulan.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($keunggulan['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        
        <div class="form-group">
            <label for="icon">Ikon (Emoji)</label>
            <input type="text" id="icon" name="icon" value="<?php echo htmlspecialchars($keunggulan['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <small>Contoh: 🌱, 🤝, 💡</small>
        </div>
        
        <div class="form-group">
            <label for="judul">Judul Keunggulan</label>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($keunggulan['judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($keunggulan['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" min="0" value="<?php echo htmlspecialchars((string)($keunggulan['urutan_tampilan'] ?? 10), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        
        <button type="submit" class="btn"><?php echo (!empty($keunggulan['id'])) ? 'Simpan Perubahan' : 'Tambah Data'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>