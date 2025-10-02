<?php
// 1. Panggil auth.php untuk memastikan hanya admin yang bisa mengakses
require_once 'auth.php';
require_once '../config/database.php';

// 2. Validasi ID dari URL. Jika tidak ada ID, kembalikan ke halaman daftar.
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: pengurus.php');
    exit;
}

$id = $_GET['id'];
$database = new Database();
$conn = $database->connect();

try {
    // 3. HAPUS FILE FOTO DARI SERVER (Langkah penting!)
    // Pertama, kita ambil nama file foto dari database sebelum record-nya dihapus.
    $stmt_select = $conn->prepare("SELECT foto FROM pengurus WHERE id = ?");
    $stmt_select->execute([$id]);
    $pengurus = $stmt_select->fetch(PDO::FETCH_ASSOC);

    // Jika ada data pengurus dan kolom 'foto' tidak kosong
    if ($pengurus && !empty($pengurus['foto'])) {
        // Tentukan path lengkap ke file foto
        $path_foto = '../assets/images/leaders/' . $pengurus['foto'];
        
        // Cek apakah file tersebut benar-benar ada, lalu hapus
        if (file_exists($path_foto)) {
            unlink($path_foto); // Perintah untuk menghapus file
        }
    }

    // 4. HAPUS RECORD DARI DATABASE
    // Setelah file foto dihapus, baru kita hapus data pengurus dari tabel.
    $stmt_delete = $conn->prepare("DELETE FROM pengurus WHERE id = ?");
    $stmt_delete->execute([$id]);

    // 5. ARAHKAN KEMBALI KE HALAMAN DAFTAR
    // Setelah semua proses selesai, kembalikan admin ke halaman daftar pengurus.
    header('Location: pengurus.php');
    exit;

} catch (PDOException $e) {
    // Jika ada error saat proses database, tampilkan pesan
    die("Error: Gagal menghapus data. " . $e->getMessage());
}
?>