<?php
require_once 'auth.php';
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Fasilitas Baru";
$fasilitas = [
    'id' => null, 'nama' => '', 'kategori' => '', 
    'deskripsi' => '', 'status' => 'aktif'
];
$error = '';

// Cek apakah ini mode EDIT (ada ID di URL)
if (isset($_GET['id'])) {
    $page_title = "Edit Data Fasilitas";
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM fasilitas WHERE id = ?");
    $stmt->execute([$id]);
    $fasilitas = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];

    if (empty($nama) || empty($kategori)) {
        $error = "Nama Fasilitas dan Kategori wajib diisi.";
    } else {
        if ($id) { // Proses UPDATE
            $stmt = $conn->prepare("UPDATE fasilitas SET nama=?, kategori=?, deskripsi=?, status=? WHERE id=?");
            $stmt->execute([$nama, $kategori, $deskripsi, $status, $id]);
        } else { // Proses INSERT
            $stmt = $conn->prepare("INSERT INTO fasilitas (nama, kategori, deskripsi, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama, $kategori, $deskripsi, $status]);
        }
        header("Location: fasilitas.php");
        exit;
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo $page_title; ?></h1>
        <a href="fasilitas.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $fasilitas['id']; ?>">
        
        <div class="form-group">
            <label for="nama">Nama Fasilitas</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($fasilitas['nama']); ?>" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($fasilitas['kategori']); ?>" required>
            <small>Contoh: Umum, Olahraga, Ibadah, dll.</small>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"><?php echo htmlspecialchars($fasilitas['deskripsi']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo ($fasilitas['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="tidak aktif" <?php echo ($fasilitas['status'] == 'tidak aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                <option value="perbaikan" <?php echo ($fasilitas['status'] == 'perbaikan') ? 'selected' : ''; ?>>Dalam Perbaikan</option>
            </select>
        </div>
        
        <button type="submit" class="btn"><?php echo ($fasilitas['id']) ? 'Simpan Perubahan' : 'Tambah Fasilitas'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>