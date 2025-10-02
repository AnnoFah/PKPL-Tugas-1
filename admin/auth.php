<?php
// Mulai session untuk bisa mengakses variabel $_SESSION
session_start();

// Cek apakah session 'admin_id' ada atau tidak
if (!isset($_SESSION['admin_id'])) {
    // Jika tidak ada, artinya admin belum login.
    // Arahkan (redirect) kembali ke halaman login.
    header('Location: index.php');
    
    // Hentikan eksekusi skrip agar konten di bawahnya tidak ditampilkan
    exit;
}

// Jika session ada, skrip akan selesai dan halaman yang memanggilnya akan lanjut ditampilkan.
?>