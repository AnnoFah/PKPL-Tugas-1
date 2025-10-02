<?php
require_once 'auth.php';
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Kegiatan Baru";
$kegiatan = ['id' => null, 'icon' => '', 'nama_kegiatan' => '', 'urutan_tampilan' => 10];
$error = '';

// Cek jika mode EDIT
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $page_title = "Edit Kegiatan Rutin";
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM kegiatan_rutin WHERE id = ?");
    $stmt->execute([$id]);
    $kegiatan = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $icon = trim($_POST['icon']);
    $nama_kegiatan = trim($_POST['nama_kegiatan']);
    $urutan_tampilan = (int)$_POST['urutan_tampilan'];

    if (empty($nama_kegiatan)) {
        $error = "Nama Kegiatan wajib diisi.";
    } else {
        try {
            if ($id) { // Proses UPDATE
                $stmt = $conn->prepare("UPDATE kegiatan_rutin SET icon=?, nama_kegiatan=?, urutan_tampilan=? WHERE id=?");
                $stmt->execute([$icon, $nama_kegiatan, $urutan_tampilan, $id]);
            } else { // Proses INSERT
                $stmt = $conn->prepare("INSERT INTO kegiatan_rutin (icon, nama_kegiatan, urutan_tampilan) VALUES (?, ?, ?)");
                $stmt->execute([$icon, $nama_kegiatan, $urutan_tampilan]);
            }
            header("Location: kegiatan_rutin.php");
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
        <a href="kegiatan_rutin.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $kegiatan['id']; ?>">
        
        <div class="form-group">
            <label for="icon">Ikon (Emoji)</label>
            <input type="text" id="icon" name="icon" value="<?php echo htmlspecialchars($kegiatan['icon']); ?>">
            <small>Contoh: 🗓️, 🎉, 🎯</small>
        </div>
        
        <div class="form-group">
            <label for="nama_kegiatan">Nama Kegiatan</label>
            <input type="text" id="nama_kegiatan" name="nama_kegiatan" value="<?php echo htmlspecialchars($kegiatan['nama_kegiatan']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" value="<?php echo htmlspecialchars($kegiatan['urutan_tampilan']); ?>">
            <small>Angka lebih kecil akan tampil lebih dulu.</small>
        </div>
        
        <button type="submit" class="btn"><?php echo ($kegiatan['id']) ? 'Simpan Perubahan' : 'Tambah Kegiatan'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>