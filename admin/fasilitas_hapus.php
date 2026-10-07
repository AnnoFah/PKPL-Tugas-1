<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$id = filter_var($_POST['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: fasilitas.php?msg=invalid_id');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    header('Location: fasilitas.php?msg=csrf_error');
    exit;
}

try {
    $database = new Database();
    $conn = $database->connect();

    // Poin 7.4: Hapus berkas gambar fasilitas jika ada dan tidak dipakai record lain
    $stmt = $conn->prepare("SELECT gambar FROM fasilitas WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && !empty($row['gambar'])) {
        $img = basename($row['gambar']);
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM fasilitas WHERE gambar = ? AND id != ?");
        $checkStmt->execute([$row['gambar'], $id]);
        if ((int)$checkStmt->fetchColumn() === 0) {
            $folders = ['../assets/images/fasilitas/', '../assets/images/sarana&prasarana/'];
            foreach ($folders as $dir) {
                if (file_exists($dir . $img) && is_file($dir . $img)) {
                    @unlink($dir . $img);
                }
            }
        }
    }

    $stmt = $conn->prepare("DELETE FROM fasilitas WHERE id = ?");
    $stmt->execute([$id]);
} catch (Throwable $e) {
    // Penanganan error terkendali
}

header('Location: fasilitas.php');
exit;