<?php
require_once 'auth.php';
require_once '../config/database.php';

// Validasi ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: keunggulan.php');
    exit;
}

$id = $_GET['id'];
$database = new Database();
$conn = $database->connect();

try {
    // Hapus record dari database
    $stmt = $conn->prepare("DELETE FROM keunggulan WHERE id = ?");
    $stmt->execute([$id]);

    // Arahkan kembali ke halaman daftar
    header('Location: keunggulan.php');
    exit;

} catch (PDOException $e) {
    die("Error: Gagal menghapus data. " . $e->getMessage());
}
?>