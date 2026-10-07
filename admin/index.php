<?php
// Mulai session di baris paling atas
session_start();

// Jika admin sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once '../config/database.php';
require_once '../config/app.php';
require_once '../config/security.php';

$error_message = '';
$success_message = '';

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success_message = 'Akun berhasil dibuat. Silakan login.';
} elseif (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $success_message = 'Password berhasil direset. Silakan login dengan password baru.';
}

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan trim data dari form (TK-04)
    $username_raw = $_POST['username'] ?? '';
    $password_raw = $_POST['password'] ?? '';
    $username = trim($username_raw);
    $password = $password_raw;

    // TCON-04: Validasi server jika field kosong
    if ($username === '' || $password === '') {
        $error_message = 'Username atau password yang Anda masukkan salah.';
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $lockout_min = defined('LOGIN_LOCKOUT_MINUTES') ? LOGIN_LOCKOUT_MINUTES : 15;
        $max_attempts = defined('LOGIN_MAX_ATTEMPTS') ? LOGIN_MAX_ATTEMPTS : 5;

        try {
            $database = new Database();
            $conn = $database->connect();

            // TK-18: Cek rate limiting pada tabel login_attempts
            $stmt = $conn->prepare(
                "SELECT COUNT(*) FROM login_attempts 
                 WHERE ip_address = ? AND username = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)"
            );
            $stmt->execute([$ip, $username, $lockout_min]);
            $failed_count = (int)$stmt->fetchColumn();

            if ($failed_count >= $max_attempts) {
                $error_message = 'Terlalu banyak percobaan login gagal. Silakan coba lagi nanti.';
            } else {
                // Cari admin di database berdasarkan username
                $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                // Verifikasi password
                if ($admin && password_verify($password, $admin['password'])) {
                    // Reset rekor percobaan gagal saat login sukses
                    $delStmt = $conn->prepare("DELETE FROM login_attempts WHERE ip_address = ? AND username = ?");
                    $delStmt->execute([$ip, $username]);

                    // TK-18: Regenerasi ID sesi untuk mencegah session fixation
                    session_regenerate_id(true);

                    // Buat sesi admin
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    $_SESSION['admin_nama'] = $admin['nama_lengkap'];

                    // Arahkan ke dashboard
                    header('Location: dashboard.php');
                    exit;
                } else {
                    // Catat percobaan login gagal
                    $insStmt = $conn->prepare("INSERT INTO login_attempts (ip_address, username, attempted_at) VALUES (?, ?, NOW())");
                    $insStmt->execute([$ip, $username]);

                    // Pesan generik sesuai REQ-002
                    $error_message = 'Username atau password yang Anda masukkan salah.';
                }
            }
        } catch (Throwable $e) {
            // TK-13: Menangkap Throwable dan menampilkan pesan terkendali
            $error_message = 'Terjadi kesalahan pada sistem.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panel Admin - RW 7 Temas</title>
    <link rel="stylesheet" href="assets/css/admin-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="login-body">

    <div class="login-container">
        <h2>Panel Admin RW 7 Temas</h2>
        <p>Silakan login untuk melanjutkan</p>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert success"><?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert error"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <form action="index.php" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>

        <div style="margin-top: 1.5rem; display: flex; justify-content: space-between; font-size: 0.9rem;">
            <a href="lupa_password.php">Lupa password?</a>
            <a href="register.php">Daftar</a>
        </div>
    </div>

</body>
</html>