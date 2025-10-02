<?php
require_once 'auth.php';
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Keunggulan Baru";
$keunggulan = ['id' => null, 'icon' => '', 'judul' => '', 'deskripsi' => '', 'urutan_tampilan' => 10];
$error = '';

// Cek jika mode EDIT
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $page_title = "Edit Keunggulan";
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM keunggulan WHERE id = ?");
    $stmt->execute([$id]);
    $keunggulan = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $icon = trim($_POST['icon']);
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $urutan_tampilan = (int)$_POST['urutan_tampilan'];

    if (empty($judul) || empty($deskripsi)) {
        $error = "Judul dan Deskripsi wajib diisi.";
    } else {
        try {
            if ($id) { // Proses UPDATE
                $stmt = $conn->prepare("UPDATE keunggulan SET icon=?, judul=?, deskripsi=?, urutan_tampilan=? WHERE id=?");
                $stmt->execute([$icon, $judul, $deskripsi, $urutan_tampilan, $id]);
            } else { // Proses INSERT
                $stmt = $conn->prepare("INSERT INTO keunggulan (icon, judul, deskripsi, urutan_tampilan) VALUES (?, ?, ?, ?)");
                $stmt->execute([$icon, $judul, $deskripsi, $urutan_tampilan]);
            }
            header("Location: keunggulan.php");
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
        <a href="keunggulan.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $keunggulan['id']; ?>">
        
        <div class="form-group">
            <label for="icon">Ikon (Emoji)</label>
            <input type="text" id="icon" name="icon" value="<?php echo htmlspecialchars($keunggulan['icon']); ?>">
            <small>Contoh: 🌱, 🤝, 💡</small>
        </div>
        
        <div class="form-group">
            <label for="judul">Judul Keunggulan</label>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($keunggulan['judul']); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($keunggulan['deskripsi']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" value="<?php echo htmlspecialchars($keunggulan['urutan_tampilan']); ?>">
        </div>
        
        <button type="submit" class="btn"><?php echo ($keunggulan['id']) ? 'Simpan Perubahan' : 'Tambah Data'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>