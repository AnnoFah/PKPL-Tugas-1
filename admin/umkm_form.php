<?php
require_once 'auth.php';
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah UMKM Baru";
$umkm = [
    'id' => null, 'nama_usaha' => '', 'deskripsi' => '', 'kategori' => 'kuliner',
    'pemilik' => '', 'alamat' => '', 'kontak' => '', 'email' => '', 'status' => 'aktif', 'gambar' => ''
];
$error = '';

// Cek apakah ini mode EDIT (ada ID di URL)
if (isset($_GET['id'])) {
    $page_title = "Edit Data UMKM";
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM umkm WHERE id = ?");
    $stmt->execute([$id]);
    $umkm = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nama_usaha = $_POST['nama_usaha'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];
    $pemilik = $_POST['pemilik'];
    $alamat = $_POST['alamat'];
    $kontak = $_POST['kontak'];
    $email = $_POST['email'];
    $status = $_POST['status'];
    $gambar_lama = $_POST['gambar_lama'] ?? '';
    $nama_gambar = $gambar_lama;

    // Logika upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['gambar']['tmp_name'];
        $file_name = $_FILES['gambar']['name'];
        $file_size = $_FILES['gambar']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $upload_dir = '../assets/images/umkm/';

        if (in_array($file_ext, $allowed_ext)) {
            if ($file_size < 2000000) { // Max 2MB
                $nama_gambar = uniqid('umkm_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $nama_gambar;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file_tmp_path, $dest_path)) {
                    if ($id && !empty($gambar_lama) && file_exists($upload_dir . $gambar_lama)) {
                        unlink($upload_dir . $gambar_lama);
                    }
                } else { $error = "Gagal memindahkan file gambar."; }
            } else { $error = "Ukuran file terlalu besar. Maksimal 2MB."; }
        } else { $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG."; }
    }

    // --- PERUBAHAN VALIDASI DI SINI ---
    if (empty($nama_usaha) || empty($kategori)) {
        $error = "Nama Usaha dan Kategori wajib diisi.";
    } else {
        if ($id) { // Proses UPDATE
            $stmt = $conn->prepare("UPDATE umkm SET nama_usaha=?, deskripsi=?, kategori=?, pemilik=?, alamat=?, kontak=?, email=?, status=?, gambar=? WHERE id=?");
            $stmt->execute([$nama_usaha, $deskripsi, $kategori, $pemilik, $alamat, $kontak, $email, $status, $nama_gambar, $id]);
        } else { // Proses INSERT
            $stmt = $conn->prepare("INSERT INTO umkm (nama_usaha, deskripsi, kategori, pemilik, alamat, kontak, email, status, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_usaha, $deskripsi, $kategori, $pemilik, $alamat, $kontak, $email, $status, $nama_gambar]);
        }
        header("Location: umkm.php");
        exit;
    }
}

require_once 'templates/header.php';
?>

<main class="content">
    <div class="content-header">
        <h1><?php echo $page_title; ?></h1>
        <a href="umkm.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $umkm['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($umkm['gambar']); ?>">
        
        <div class="form-group">
            <label for="nama_usaha">Nama Usaha</label>
            <input type="text" id="nama_usaha" name="nama_usaha" value="<?php echo htmlspecialchars($umkm['nama_usaha']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="pemilik">Nama Pemilik</label>
            <input type="text" id="pemilik" name="pemilik" value="<?php echo htmlspecialchars($umkm['pemilik']); ?>">
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Usaha</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"><?php echo htmlspecialchars($umkm['deskripsi']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Gambar Usaha</label>
             <?php if (!empty($umkm['gambar'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/images/umkm/<?php echo htmlspecialchars($umkm['gambar']); ?>" alt="Gambar saat ini" style="max-width: 200px; border-radius: 5px;">
                </div>
            <?php endif; ?>
            <div class="file-upload-wrapper">
                <input type="file" id="gambar" name="gambar" class="file-input">
                <label for="gambar" class="file-label">
                    <span class="file-button">Pilih File</span>
                    <span class="file-name">Belum ada file yang dipilih</span>
                </label>
            </div>
            <small>Kosongkan jika tidak ingin mengubah gambar. Max: 2MB.</small>
        </div>
        
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="kuliner" <?php echo ($umkm['kategori'] == 'kuliner') ? 'selected' : ''; ?>>Kuliner</option>
                <option value="kerajinan" <?php echo ($umkm['kategori'] == 'kerajinan') ? 'selected' : ''; ?>>Kerajinan</option>
                <option value="hiburan" <?php echo ($umkm['kategori'] == 'hiburan') ? 'selected' : ''; ?>>Hiburan</option>
                <option value="jasa" <?php echo ($umkm['kategori'] == 'jasa') ? 'selected' : ''; ?>>Jasa</option>
                <option value="toko" <?php echo ($umkm['kategori'] == 'toko') ? 'selected' : ''; ?>>Toko</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($umkm['alamat']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="kontak">Nomor Kontak (WhatsApp)</label>
            <input type="text" id="kontak" name="kontak" value="<?php echo htmlspecialchars($umkm['kontak']); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($umkm['email']); ?>">
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo ($umkm['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="nonaktif" <?php echo ($umkm['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
            </select>
        </div>
        
        <button type="submit" class="btn"><?php echo ($umkm['id']) ? 'Simpan Perubahan' : 'Tambah UMKM'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>