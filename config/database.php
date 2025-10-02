<?php
/*
=================================================================
  FILE KONFIGURASI DATABASE & FUNGSI BANTU
=================================================================
  PERHATIAN: 
  File ini sangat KRUSIAL. Kesalahan dalam mengubah informasi
  koneksi database akan menyebabkan seluruh website TIDAK BISA 
  menampilkan data (berita, UMKM, dll).
=================================================================
*/


// BAGIAN 1: KONEKSI KE DATABASE
class Database {
 
    // --- INFORMASI AKSES DATABASE ---
    private $host = 'localhost';
    private $db_name = 'rw7_temas'; //nama database
    private $username = 'root';
    private $password = '';
    private $conn;
 

    // --- FUNGSI UNTUK MENGHUBUNGKAN DIRI KE DATABASE ---
    public function connect() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $e) {
            echo "Connection error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}


//=================================================================
// BAGIAN 2: FUNGSI-FUNGSI BANTU (HELPERS)
// Ini adalah "perkakas" kecil yang berguna dan sering dipakai di banyak halaman.
//=================================================================

/**
 * Membersihkan data input dari form agar aman.
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Mengubah judul menjadi format URL yang rapi (contoh: "ini-judul-berita").
 */
function generate_slug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', "-", $slug);
    return $slug;
}

/**
 * Mengubah format tanggal dari database menjadi format Indonesia (contoh: 24 Agustus 2025).
 */
function format_date($dateString) {
    if (empty($dateString)) {
        return '';
    }
    // Mengatur locale ke bahasa Indonesia agar nama bulan menjadi bahasa Indonesia
    setlocale(LC_TIME, 'id_ID.UTF-8', 'Indonesian_Indonesia.1252', 'indonesian');
    $timestamp = strtotime($dateString);
    return strftime('%d %B %Y', $timestamp);
}

/**
 * Membuat ringkasan teks (excerpt) dan memastikan tidak memotong kata di tengah.
 */
function get_excerpt($text, $limit = 100) {
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    // Potong teks sesuai batas limit
    $text = mb_substr($text, 0, $limit);
    // Cari spasi terakhir untuk menghindari pemotongan kata
    $last_space = mb_strrpos($text, ' ');
    if ($last_space !== false) {
        $text = mb_substr($text, 0, $last_space);
    }
    return $text . '...';
}

?>