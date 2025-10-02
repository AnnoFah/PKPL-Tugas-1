<?php
require_once 'auth.php';
require_once '../config/database.php';

// Pastikan ada ID yang dikirim
if (!isset($_GET['id'])) {
    header('Location: berita.php');
    exit;
}

$id = $_GET['id'];
$database = new Database();
$conn = $database->connect();

try {
    // Hapus data dari database
    $stmt = $conn->prepare("DELETE FROM berita WHERE id = ?");
    $stmt->execute([$id]);

    // Arahkan kembali ke halaman daftar berita
    header('Location: berita.php');
    exit;

} catch (PDOException $e) {
    // Jika ada error, bisa ditampilkan atau dicatat ke log
    die("Error: Gagal menghapus data. " . $e->getMessage());
}
?>