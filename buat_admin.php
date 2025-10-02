<?php
// Panggil file koneksi database Anda
require_once 'config/database.php';

echo "<h1>Membuat User Admin...</h1>";

// --- GANTI DETAIL DI BAWAH INI SESUAI KEINGINAN ANDA ---
$username_baru     = 'Admin01'; //isi username
$password_baru     = 'Admin123'; // isi dengan password yang kuat
$nama_lengkap_baru = 'Administrator Website';
// ----------------------------------------------------

// Buat koneksi ke database
$database = new Database();
$conn = $database->connect();

// Enkripsi password menggunakan fungsi bawaan PHP yang aman
$hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);

echo "<p>Username: " . htmlspecialchars($username_baru) . "</p>";
echo "<p>Password yang akan disimpan (sudah di-hash): " . $hashed_password . "</p>";

try {
    // Siapkan query untuk memasukkan data admin baru
    $stmt = $conn->prepare("INSERT INTO admin (username, password, nama_lengkap) VALUES (?, ?, ?)");
    
    // Eksekusi query dengan data yang sudah disiapkan
    $stmt->execute([$username_baru, $hashed_password, $nama_lengkap_baru]);
    
    echo "<h2>SUKSES! User admin berhasil dibuat.</h2>";

} catch (PDOException $e) {
    echo "<h2>ERROR! Gagal membuat user admin.</h2>";
    echo "<p>Pesan Error: " . $e->getMessage() . "</p>";
}
?>