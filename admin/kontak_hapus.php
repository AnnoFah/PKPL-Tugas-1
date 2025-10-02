<?php
require_once 'auth.php'; // Pastikan hanya admin yang bisa mengakses
require_once '../config/database.php';

// Cek apakah ID ada dan valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_pesan = intval($_GET['id']);
    
    $database = new Database();
    $conn = $database->connect();
    
    try {
        // Siapkan query DELETE dengan prepared statement untuk keamanan
        $stmt = $conn->prepare("DELETE FROM kontak_masuk WHERE id = ?");
        
        // Eksekusi query
        $stmt->execute([$id_pesan]);
        
        // Setelah berhasil, arahkan kembali ke halaman daftar pesan
        header('Location: kontak_masuk.php');
        exit;
        
    } catch (PDOException $e) {
        // Jika ada error database, tampilkan pesan
        die("Error: Gagal menghapus pesan. " . $e->getMessage());
    }
} else {
    // Jika ID tidak valid atau tidak ada, arahkan kembali
    header('Location: kontak_masuk.php');
    exit;
}
?>