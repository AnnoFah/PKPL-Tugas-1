<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$id = filter_var($_POST['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: kegiatan_rutin.php?msg=invalid_id');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    header('Location: kegiatan_rutin.php?msg=csrf_error');
    exit;
}

try {
    $database = new Database();
    $conn = $database->connect();
    $stmt = $conn->prepare("DELETE FROM kegiatan_rutin WHERE id = ?");
    $stmt->execute([$id]);
} catch (Throwable $e) {
    // Penanganan terkendali
}

header('Location: kegiatan_rutin.php');
exit;