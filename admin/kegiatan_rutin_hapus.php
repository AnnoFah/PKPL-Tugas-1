<?php
require_once 'auth.php';
require_once '../config/database.php';

// Validasi ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: kegiatan_rutin.php');
    exit;
}

$id = $_GET['id'];
$database = new Database();
$conn = $database->connect();

try {
    // Hapus record dari database
    $stmt = $conn->prepare("DELETE FROM kegiatan_rutin WHERE id = ?");
    $stmt->execute([$id]);

    // Arahkan kembali ke halaman daftar
    header('Location: kegiatan_rutin.php');
    exit;

} catch (PDOException $e) {
    die("Error: Gagal menghapus data. " . $e->getMessage());
}
?>