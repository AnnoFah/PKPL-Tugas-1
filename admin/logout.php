<?php
// 1. Selalu mulai session di awal
session_start();

// 2. Hapus semua variabel session yang sudah terdaftar
// Mengosongkan array $_SESSION
$_SESSION = array();

// 3. Hancurkan session secara permanen
// Ini akan menghapus data session dari server
session_destroy();

// 4. Arahkan (redirect) pengguna kembali ke halaman login
header("Location: index.php");

// 5. Pastikan tidak ada kode lain yang dieksekusi setelah redirect
exit;
?>