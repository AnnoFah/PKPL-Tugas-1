<?php
require_once 'auth.php';
require_once '../config/database.php';

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header('Location: fasilitas.php');
    exit;
}

$id = $_GET['id'];
$database = new Database();
$conn = $database->connect();

try {
    // Hapus data dari database berdasarkan ID
    $stmt = $conn->prepare("DELETE FROM fasilitas WHERE id = ?");
    $stmt->execute([$id]);

    // Arahkan kembali ke halaman daftar fasilitas
    header('Location: fasilitas.php');
    exit;

} catch (PDOException $e) {
    die("Error: Gagal menghapus data. " . $e->getMessage());
}
?>