<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

// Validasi id integer (TC-FN-47, TK-14)
$id = filter_var($_POST['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: kontak_masuk.php?msg=invalid_id');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    header('Location: kontak_masuk.php?msg=csrf_error');
    exit;
}

try {
    $database = new Database();
    $conn = $database->connect();
    $stmt = $conn->prepare("DELETE FROM kontak_masuk WHERE id = ?");
    $stmt->execute([$id]);
} catch (Throwable $e) {
    // Kegagalan ditangani secara terkendali tanpa fatal error
}

header('Location: kontak_masuk.php');
exit;