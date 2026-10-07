<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$id = filter_var($_POST['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: umkm.php?msg=invalid_id');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    header('Location: umkm.php?msg=csrf_error');
    exit;
}

$database = new Database();
$conn = $database->connect();

try {
    // Hapus file gambar terkait jika ada (TCON-33)
    $stmt = $conn->prepare("SELECT gambar FROM umkm WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && !empty($row['gambar'])) {
        $upload_dir  = '../assets/images/umkm/';
        $gambar_file = basename($row['gambar']);
        $file_path   = $upload_dir . $gambar_file;
        if (file_exists($file_path) && is_file($file_path)) {
            @unlink($file_path);
        }
    }

    $stmt = $conn->prepare("DELETE FROM umkm WHERE id = ?");
    $stmt->execute([$id]);

} catch (Throwable $e) {
    // Penanganan error terkendali
}

header('Location: umkm.php');
exit;