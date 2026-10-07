<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$id = filter_var($_POST['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: pengurus.php?msg=invalid_id');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    header('Location: pengurus.php?msg=csrf_error');
    exit;
}

try {
    $database = new Database();
    $conn = $database->connect();

    // Hapus file foto dari disk (TK-05, TCON-41)
    $stmt_select = $conn->prepare("SELECT foto FROM pengurus WHERE id = ?");
    $stmt_select->execute([$id]);
    $pengurus = $stmt_select->fetch(PDO::FETCH_ASSOC);

    if ($pengurus && !empty($pengurus['foto'])) {
        $path_foto = '../assets/images/leaders/' . basename($pengurus['foto']);
        if (file_exists($path_foto) && is_file($path_foto)) {
            @unlink($path_foto);
        }
    }

    $stmt_delete = $conn->prepare("DELETE FROM pengurus WHERE id = ?");
    $stmt_delete->execute([$id]);

} catch (Throwable $e) {
    // Penanganan terkendali
}

header('Location: pengurus.php');
exit;