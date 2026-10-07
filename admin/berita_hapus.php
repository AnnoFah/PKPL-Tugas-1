<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

// TK-05: Validasi id integer
$id = filter_var($_POST['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: berita.php?msg=invalid_id');
    exit;
}

// TK-14: POST + verifikasi CSRF (fallback GET dialihkan terkendali)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    header('Location: berita.php?msg=csrf_error');
    exit;
}

$database = new Database();
$conn = $database->connect();

try {
    // TK-05: Ambil data gambar berita dan hapus filenya dengan aman
    $stmt = $conn->prepare("SELECT gambar FROM berita WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && !empty($row['gambar'])) {
        $upload_dir  = '../assets/images/news/';
        $gambar_file = basename($row['gambar']);
        $file_path   = $upload_dir . $gambar_file;
        if (file_exists($file_path) && is_file($file_path)) {
            @unlink($file_path);
        }
    }

    // Hapus data dari database
    $stmt = $conn->prepare("DELETE FROM berita WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: berita.php');
    exit;

} catch (Throwable $e) {
    header('Location: berita.php?msg=error');
    exit;
}