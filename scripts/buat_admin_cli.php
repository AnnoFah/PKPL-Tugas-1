<?php
/**
 * scripts/buat_admin_cli.php
 * Skrip CLI Pembuat Akun Admin (TK-01, R-01)
 * Hanya dapat dijalankan melalui CLI (Command Line Interface).
 *
 * Penggunaan:
 *   php scripts/buat_admin_cli.php [username] [password] [nama_lengkap] [email]
 * Atau tanpa argumen untuk mode interaktif via STDIN.
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    echo "Akses ditolak: Skrip ini hanya dapat dijalankan melalui Command Line Interface (CLI).\n";
    exit(1);
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

echo "========================================================\n";
echo "  PEMBUAT AKUN ADMIN CLI - RW 7 TEMAS (TK-01)\n";
echo "========================================================\n\n";

// Ambil input dari argumen CLI ($argv) atau minta interaktif
$username = $argv[1] ?? '';
$password = $argv[2] ?? '';
$nama     = $argv[3] ?? '';
$email    = $argv[4] ?? '';

if ($username === '') {
    echo "Masukkan Username (4-50 karakter, lowercase): ";
    $username = trim((string)fgets(STDIN));
}

if ($password === '') {
    echo "Masukkan Password (minimal 8 karakter): ";
    $password = trim((string)fgets(STDIN));
}

if ($nama === '') {
    echo "Masukkan Nama Lengkap: ";
    $nama = trim((string)fgets(STDIN));
}

if ($email === '') {
    echo "Masukkan Email (opsional, tekan enter untuk lewati): ";
    $email = trim((string)fgets(STDIN));
}

// Normalisasi dan validasi
$username_norm = strtolower(trim($username));
$nama = trim($nama);
$email = trim($email);

if (strlen($username_norm) < 4 || strlen($username_norm) > 50) {
    echo "[ERROR] Username harus 4 sampai 50 karakter.\n";
    exit(1);
}

if (!preg_match('/^[a-z0-9_]+$/', $username_norm)) {
    echo "[ERROR] Username hanya boleh huruf kecil, angka, dan underscore.\n";
    exit(1);
}

if ($nama === '') {
    echo "[ERROR] Nama lengkap wajib diisi.\n";
    exit(1);
}

if (strlen($password) < 8) {
    echo "[ERROR] Password minimal 8 karakter.\n";
    exit(1);
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "[ERROR] Format email tidak valid.\n";
    exit(1);
}

try {
    $db = new Database();
    $conn = $db->connect();

    // Cek keunikan username
    $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ? LIMIT 1");
    $stmt->execute([$username_norm]);
    if ($stmt->fetch()) {
        echo "[ERROR] Username '{$username_norm}' sudah dipakai.\n";
        exit(1);
    }

    // Cek keunikan email jika diisi
    if ($email !== '') {
        $stmt = $conn->prepare("SELECT id FROM admin WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo "[ERROR] Email '{$email}' sudah dipakai.\n";
            exit(1);
        }
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $email_val = ($email !== '') ? $email : null;

    $stmt = $conn->prepare(
        "INSERT INTO admin (username, nama_lengkap, password, email) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$username_norm, $nama, $hash, $email_val]);

    echo "\n[SUKSES] Akun admin '{$username_norm}' ({$nama}) berhasil dibuat!\n";
    exit(0);

} catch (Throwable $e) {
    echo "\n[ERROR DATABASE] Gagal membuat admin: " . $e->getMessage() . "\n";
    exit(1);
}
