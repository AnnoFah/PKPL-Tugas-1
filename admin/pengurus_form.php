<?php
require_once 'auth.php';
require_once '../config/database.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Pengurus Baru";
$pengurus = [
    'id' => null, 'nama' => '', 'jabatan' => '', 'deskripsi' => '',
    'foto' => '', 'kontak' => '', 'urutan_tampilan' => 10
];
$error = '';

// Cek apakah ini mode EDIT (ada ID di URL)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $page_title = "Edit Data Pengurus";
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM pengurus WHERE id = ?");
    $stmt->execute([$id]);
    $pengurus = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nama = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);
    $deskripsi = trim($_POST['deskripsi']);
    $kontak = trim($_POST['kontak']);
    $urutan_tampilan = (int)$_POST['urutan_tampilan'];
    
    $foto_lama = $_POST['foto_lama'] ?? '';
    $nama_foto = $foto_lama;

    // Logika upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['foto']['tmp_name'];
        $file_name = $_FILES['foto']['name'];
        $file_size = $_FILES['foto']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $upload_dir = '../assets/images/leaders/';

        if (in_array($file_ext, $allowed_ext)) {
            if ($file_size < 2000000) { // Max 2MB
                $nama_foto = uniqid('pengurus_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $nama_foto;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file_tmp_path, $dest_path)) {
                    // Jika upload berhasil & ini mode edit, hapus foto lama
                    if ($id && !empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
                        unlink($upload_dir . $foto_lama);
                    }
                } else { $error = "Gagal memindahkan file foto."; }
            } else { $error = "Ukuran file terlalu besar. Maksimal 2MB."; }
        } else { $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG."; }
    }

    // Validasi input
    if (empty($nama) || empty($jabatan)) {
        $error = "Nama dan Jabatan wajib diisi.";
    }

    if (empty($error)) {
        try {
            if ($id) { // Proses UPDATE
                $stmt = $conn->prepare("UPDATE pengurus SET nama=?, jabatan=?, deskripsi=?, foto=?, kontak=?, urutan_tampilan=? WHERE id=?");
                $stmt->execute([$nama, $jabatan, $deskripsi, $nama_foto, $kontak, $urutan_tampilan, $id]);
            } else { // Proses INSERT
                $stmt = $conn->prepare("INSERT INTO pengurus (nama, jabatan, deskripsi, foto, kontak, urutan_tampilan) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nama, $jabatan, $deskripsi, $nama_foto, $kontak, $urutan_tampilan]);
            }
            header("Location: pengurus.php");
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
        <a href="pengurus.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $pengurus['id']; ?>">
        <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($pengurus['foto']); ?>">
        
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($pengurus['nama']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="jabatan">Jabatan</label>
            <input type="text" id="jabatan" name="jabatan" value="<?php echo htmlspecialchars($pengurus['jabatan']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="deskripsi">Deskripsi Singkat</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"><?php echo htmlspecialchars($pengurus['deskripsi']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Foto</label>
             <?php if (!empty($pengurus['foto'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/images/leaders/<?php echo htmlspecialchars($pengurus['foto']); ?>" alt="Foto saat ini" style="max-width: 150px; border-radius: 5px;">
                </div>
            <?php endif; ?>
            <div class="file-upload-wrapper">
                <input type="file" id="foto" name="foto" class="file-input">
                <label for="foto" class="file-label">
                    <span class="file-button">Pilih File</span>
                    <span class="file-name">Belum ada file dipilih</span>
                </label>
            </div>
            <small>Kosongkan jika tidak ingin mengubah foto. Max: 2MB.</small>
        </div>

        <div class="form-group">
            <label for="kontak">Nomor Kontak (WhatsApp)</label>
            <input type="text" id="kontak" name="kontak" value="<?php echo htmlspecialchars($pengurus['kontak']); ?>">
        </div>

        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" value="<?php echo htmlspecialchars($pengurus['urutan_tampilan']); ?>">
            <small>Angka lebih kecil akan tampil lebih dulu (misal: Ketua RW = 1, Sekretaris = 2).</small>
        </div>
        
        <button type="submit" class="btn"><?php echo ($pengurus['id']) ? 'Simpan Perubahan' : 'Tambah Pengurus'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>