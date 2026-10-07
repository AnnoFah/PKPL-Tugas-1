<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/validation.php';

$database = new Database();
$conn = $database->connect();

// Inisialisasi variabel
$page_title = "Tambah Pengurus Baru";
$pengurus = [
    'id' => null, 'nama' => '', 'jabatan' => '', 'deskripsi' => '',
    'foto' => '', 'kontak' => '', 'urutan_tampilan' => 10
];
$error = '';

// TK-15: Mode EDIT dengan penanganan ID tidak ditemukan tanpa warning
if (isset($_GET['id'])) {
    $id_param = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id_param || $id_param <= 0) {
        header("Location: pengurus.php?msg=not_found");
        exit;
    }
    $page_title = "Edit Data Pengurus";
    $stmt = $conn->prepare("SELECT * FROM pengurus WHERE id = ?");
    $stmt->execute([$id_param]);
    $pengurus = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$berita = $pengurus) {
        header("Location: pengurus.php?msg=not_found");
        exit;
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TK-14: CSRF
    if (!csrf_verify()) {
        $error = "Token keamanan tidak valid atau telah kedaluwarsa.";
    }

    $id        = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $nama      = trim($_POST['nama'] ?? '');
    $jabatan   = trim($_POST['jabatan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $kontak    = trim($_POST['kontak'] ?? '');
    $urutan_raw = trim((string)($_POST['urutan_tampilan'] ?? '10'));
    
    $foto_lama = trim($_POST['foto_lama'] ?? '');
    $nama_foto = $foto_lama;

    $pengurus['nama']            = $nama;
    $pengurus['jabatan']         = $jabatan;
    $pengurus['deskripsi']       = $deskripsi;
    $pengurus['kontak']          = $kontak;
    $pengurus['urutan_tampilan'] = $urutan_raw;

    // TCON-40, REQ-016: Validasi numerik urutan tampilan (bilangan bulat tidak negatif)
    if ($error === '') {
        if (!is_non_negative_integer($urutan_raw)) {
            $error = "Urutan tampilan harus berupa bilangan bulat tidak negatif.";
        }
    }

    // Logika upload foto baru (TK-10, REQ-016)
    if ($error === '' && isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['foto']['tmp_name'];
        $file_name     = $_FILES['foto']['name'];
        $file_size     = $_FILES['foto']['size'];
        $file_ext      = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $upload_dir  = '../assets/images/leaders/';

        if (in_array($file_ext, $allowed_ext, true)) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file_tmp_path);
            $allowed_mimes = ['image/jpeg', 'image/png'];

            if (!in_array($mime, $allowed_mimes, true) || @getimagesize($file_tmp_path) === false) {
                $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
            } elseif ($file_size >= 2000000) {
                $error = "Ukuran file terlalu besar. Maksimal 2MB.";
            } else {
                $nama_foto = uniqid('pengurus_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $nama_foto;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file_tmp_path, $dest_path)) {
                    if ($id && $foto_lama !== '' && file_exists($upload_dir . basename($foto_lama))) {
                        @unlink($upload_dir . basename($foto_lama));
                    }
                } else {
                    $error = "Gagal memindahkan file foto.";
                }
            }
        } else {
            $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
        }
    }

    // TK-04: Validasi wajib isi
    if ($error === '') {
        if ($nama === '' || $jabatan === '') {
            $error = "Nama dan Jabatan wajib diisi.";
        } else {
            try {
                $urutan_tampilan = (int)$urutan_raw;
                if ($id) {
                    $stmt = $conn->prepare("UPDATE pengurus SET nama=?, jabatan=?, deskripsi=?, foto=?, kontak=?, urutan_tampilan=? WHERE id=?");
                    $stmt->execute([$nama, $jabatan, $deskripsi, $nama_foto, $kontak, $urutan_tampilan, $id]);
                } else {
                    $stmt = $conn->prepare("INSERT INTO pengurus (nama, jabatan, deskripsi, foto, kontak, urutan_tampilan) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$nama, $jabatan, $deskripsi, $nama_foto, $kontak, $urutan_tampilan]);
                }
                header("Location: pengurus.php");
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
        <a href="pengurus.php" class="btn">Kembali ke Daftar</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)($pengurus['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($pengurus['foto'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        
        <div class="form-group">
            <label for="nama">Nama Lengkap <span style="color:#e74c3c">*</span></label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($pengurus['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="jabatan">Jabatan <span style="color:#e74c3c">*</span></label>
            <input type="text" id="jabatan" name="jabatan" value="<?php echo htmlspecialchars($pengurus['jabatan'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="kontak">Kontak/No. HP</label>
            <input type="text" id="kontak" name="kontak" value="<?php echo htmlspecialchars($pengurus['kontak'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="urutan_tampilan">Urutan Tampilan</label>
            <input type="number" id="urutan_tampilan" name="urutan_tampilan" min="0" value="<?php echo htmlspecialchars((string)($pengurus['urutan_tampilan'] ?? '10'), ENT_QUOTES, 'UTF-8'); ?>" required>
            <small>Bilangan bulat tidak negatif. Angka lebih kecil akan tampil lebih dulu.</small>
        </div>
        
        <div class="form-group">
            <label for="deskripsi">Deskripsi Singkat</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($pengurus['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="form-group">
            <label for="foto">Foto</label>
            <?php if (!empty($pengurus['foto'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../assets/images/leaders/<?php echo htmlspecialchars($pengurus['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="Foto saat ini" style="max-width: 150px; border-radius: 5px;">
                </div>
            <?php endif; ?>
            <input type="file" id="foto" name="foto">
            <small>Kosongkan jika tidak ingin mengubah foto. Maks: 2MB. Tipe: JPG, JPEG, PNG.</small>
        </div>
        
        <button type="submit" class="btn"><?php echo (!empty($pengurus['id'])) ? 'Simpan Perubahan' : 'Tambah Pengurus'; ?></button>
    </form>
</main>

<?php require_once 'templates/footer.php'; ?>