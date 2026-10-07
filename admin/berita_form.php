<?php
require_once 'auth.php';
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Berita Baru";
$berita = [
    'id' => null, 'judul' => '', 'konten' => '', 'excerpt' => '', 
    'kategori' => '', 'penulis' => '', 'status' => 'draft', 'gambar' => ''
];
$error = '';

// Cek apakah ini mode EDIT (ada ID di URL)
if (isset($_GET['id'])) {
    $page_title = "Edit Berita";
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->execute([$id]);
    $berita = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'] ?? null;
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $excerpt = $_POST['excerpt'];
    $kategori = $_POST['kategori'];
    $penulis = $_POST['penulis'];
    $status = $_POST['status'];
    $slug = generate_slug($judul);
    $gambar_lama = $_POST['gambar_lama'] ?? '';
    $nama_gambar = $gambar_lama;

    // --- LOGIKA UPLOAD GAMBAR BARU DIMULAI DI SINI ---
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['gambar']['tmp_name'];
        $file_name = $_FILES['gambar']['name'];
        $file_size = $_FILES['gambar']['size'];
        $file_type = $_FILES['gambar']['type'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $upload_dir = '../assets/images/news/';

        if (in_array($file_ext, $allowed_ext)) {
            if ($file_size < 2000000) { // Max 2MB
                // Buat nama file unik untuk menghindari tumpang tindih
                $nama_gambar = uniqid('berita_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $nama_gambar;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file_tmp_path, $dest_path)) {
                    // Jika upload berhasil & ini mode edit, hapus gambar lama
                    if ($id && !empty($gambar_lama) && file_exists($upload_dir . $gambar_lama)) {
                        unlink($upload_dir . $gambar_lama);
                    }
                } else {
                    $error = "Gagal memindahkan file gambar.";
                }
            } else {
                $error = "Ukuran file terlalu besar. Maksimal 2MB.";
            }
        } else {
            $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
        }
    }
    // --- LOGIKA UPLOAD GAMBAR SELESAI ---

    // Lanjutkan proses jika tidak ada error dari upload gambar
    if (empty($error)) {
        if (empty($judul) || empty($konten)) {
            $error = "Judul dan Konten wajib diisi.";
        } else {
            if ($id) { // Proses UPDATE
                $stmt = $conn->prepare("UPDATE berita SET judul=?, slug=?, konten=?, excerpt=?, kategori=?, penulis=?, status=?, gambar=? WHERE id=?");
                $stmt->execute([$judul, $slug, $konten, $excerpt, $kategori, $penulis, $status, $nama_gambar, $id]);
            } else { // Proses INSERT
                $stmt = $conn->prepare("INSERT INTO berita (judul, slug, konten, excerpt, kategori, penulis, status, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$judul, $slug, $konten, $excerpt, $kategori, $penulis, $status, $nama_gambar]);
            }
            header("Location: berita.php");
            exit;
        }
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo $page_title; ?></h1>
        <a href="berita.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $berita['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($berita['gambar']); ?>">
        
        <div class="form-group">
            <label for="judul">Judul Berita</label>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($berita['judul']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="konten">Konten Lengkap</label>
            <textarea id="konten" name="konten" rows="10" required><?php echo htmlspecialchars($berita['konten']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="excerpt">Ringkasan (Excerpt)</label>
            <textarea id="excerpt" name="excerpt" rows="3"><?php echo htmlspecialchars($berita['excerpt']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="gambar">Gambar Utama</label>
            <?php if (!empty($berita['gambar'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/images/news/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="Gambar saat ini" style="max-width: 200px; border-radius: 5px;">
                    <p><small>Gambar saat ini: <?php echo htmlspecialchars($berita['gambar']); ?></small></p>
                </div>
            <?php endif; ?>
            <input type="file" id="gambar" name="gambar">
            <small>Kosongkan jika tidak ingin mengubah gambar. Max: 2MB. Tipe: JPG, PNG, JPEG.</small>
        </div>
        
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" value="<?php echo htmlspecialchars($berita['kategori']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" value="<?php echo htmlspecialchars($berita['penulis']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="draft" <?php echo ($berita['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                <option value="published" <?php echo ($berita['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
            </select>
        </div>
        
        <button type="submit" class="btn"><?php echo ($berita['id']) ? 'Simpan Perubahan' : 'Tambah Berita'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>