<?php
require_once 'auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

$id = filter_var($_POST['id'] ?? ($_GET['id'] ?? null), FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: keunggulan.php?msg=invalid_id');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    header('Location: keunggulan.php?msg=csrf_error');
    exit;
}

try {
    $database = new Database();
    $conn = $database->connect();
    $stmt = $conn->prepare("DELETE FROM keunggulan WHERE id = ?");
    $stmt->execute([$id]);
} catch (Throwable $e) {
    // Penanganan error terkendali
}

header('Location: keunggulan.php');
exit;