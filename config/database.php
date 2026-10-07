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

// BAGIAN 1: KONEKSI KE DATABASE (TK-13)
class Database {
 
    // --- INFORMASI AKSES DATABASE ---
    private $host = 'localhost';
    private $db_name = 'rw7_temas';
    private $username = 'root';
    private $password = '';
    private $conn;

    // --- FUNGSI UNTUK MENGHUBUNGKAN DIRI KE DATABASE ---
    // TK-13: Melempar PDOException langsung alih-alih echo pesan error.
    public function connect() {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        return $this->conn;
    }
}


//=================================================================
// BAGIAN 2: FUNGSI-FUNGSI BANTU (HELPERS)
//=================================================================

/**
 * Membersihkan data input dari form agar aman.
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Mengubah judul menjadi format URL yang rapi (slug).
 * TK-11: trim '-' di tepi dan transliterasi karakter beraksen.
 */
function generate_slug($string) {
    if (function_exists('iconv')) {
        $trans = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);
        if ($trans !== false) {
            $string = $trans;
        }
    }
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

/**
 * Mengubah format tanggal dari database menjadi format Indonesia (contoh: 24 Agustus 2025).
 * TK-12: Menggunakan DateTime + peta nama bulan Indonesia (tidak bergantung locale).
 */
function format_date($dateString) {
    if (empty($dateString)) {
        return '';
    }
    try {
        $dt = new DateTime($dateString);
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $d = (int)$dt->format('j');
        $m = (int)$dt->format('n');
        $y = $dt->format('Y');
        return "{$d} {$bulan[$m]} {$y}";
    } catch (Throwable $e) {
        return $dateString;
    }
}

/**
 * Membuat ringkasan teks (excerpt) dan memastikan tidak memotong kata di tengah.
 */
function get_excerpt($text, $limit = 100) {
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    $text = mb_substr($text, 0, $limit);
    $last_space = mb_strrpos($text, ' ');
    if ($last_space !== false) {
        $text = mb_substr($text, 0, $last_space);
    }
    return $text . '...';
}