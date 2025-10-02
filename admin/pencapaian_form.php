<?php
require_once 'auth.php';
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Pencapaian Baru";
$pencapaian = ['id' => null, 'icon' => '', 'judul_pencapaian' => '', 'keterangan' => '', 'tahun' => date('Y'), 'urutan_tampilan' => 10];
$error = '';

// Cek jika mode EDIT
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $page_title = "Edit Pencapaian";
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM pencapaian WHERE id = ?");
    $stmt->execute([$id]);
    $pencapaian = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $icon = trim($_POST['icon']);
    $judul_pencapaian = trim($_POST['judul_pencapaian']);
    $keterangan = trim($_POST['keterangan']);
    $tahun = (int)$_POST['tahun'];
    $urutan_tampilan = (int)$_POST['urutan_tampilan'];

    if (empty($judul_pencapaian)) {
        $error = "Judul Pencapaian wajib diisi.";
    } else {
        try {
            if ($id) { // Proses UPDATE
                $stmt = $conn->prepare("UPDATE pencapaian SET icon=?, judul_pencapaian=?, keterangan=?, tahun=?, urutan_tampilan=? WHERE id=?");
                $stmt->execute([$icon, $judul_pencapaian, $keterangan, $tahun, $urutan_tampilan, $id]);
            } else { // Proses INSERT
                $stmt = $conn->prepare("INSERT INTO pencapaian (icon, judul_pencapaian, keterangan, tahun, urutan_tampilan) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$icon, $judul_pencapaian, $keterangan, $tahun, $urutan_tampilan]);
            }
            header("Location: pencapaian.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error database: " . $e->getMessage();
        }
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo $page_title; ?></h1>
        <a href="pencapaian.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $pencapaian['id']; ?>">
        
        <div class="form-group">
            <label for="icon">Ikon (Emoji)</label>
            <input type="text" id="icon" name="icon" value="<?php echo htmlspecialchars($pencapaian['icon']); ?>">
            <small>Contoh: 🏆, 🥇, 🌟</small>
        </div>
        
        <div class="form-group">
            <label for="judul_pencapaian">Judul Pencapaian</label>
            <input type="text" id="judul_pencapaian" name="judul_pencapaian" value="<?php echo htmlspecialchars($pencapaian['judul_pencapaian']); ?>" required>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <input type="text" id="keterangan" name="keterangan" value="<?php echo htmlspecialchars($pencapaian['keterangan']); ?>">
            <small>Contoh: Dinas Lingkungan Hidup Kota Batu</small>
        </div>
        
        <div class="form-group">
            <label for="tahun">Tahun</label>
            <input type="number" id="tahun" name="tahun" value="<?php echo htmlspecialchars($pencapaian['tahun']); ?>" required>
        </div>

        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" value="<?php echo htmlspecialchars($pencapaian['urutan_tampilan']); ?>">
        </div>
        
        <button type="submit" class="btn"><?php echo ($pencapaian['id']) ? 'Simpan Perubahan' : 'Tambah Data'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>