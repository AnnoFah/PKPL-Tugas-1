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
require_once '../src/Auth/AdminRepositoryInterface.php';
require_once '../src/Auth/PdoAdminRepository.php';
require_once '../src/Auth/SessionInterface.php';
require_once '../src/Auth/NativeSession.php';
require_once '../src/Auth/LoginAttemptServiceInterface.php';
require_once '../src/Auth/PdoLoginAttemptService.php';
require_once '../src/Auth/AuthService.php';

use App\Auth\PdoAdminRepository;
use App\Auth\NativeSession;
use App\Auth\PdoLoginAttemptService;
use App\Auth\AuthService;

$error_message = '';
$success_message = '';

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success_message = 'Akun berhasil dibuat. Silakan login.';
} elseif (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $success_message = 'Password berhasil direset. Silakan login dengan password baru.';
}

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_raw = $_POST['username'] ?? '';
    $password_raw = $_POST['password'] ?? '';
    $username = trim($username_raw);
    $password = $password_raw;

    // TCON-04: Validasi field kosong
    if ($username === '' || $password === '') {
        $error_message = 'Username atau password yang Anda masukkan salah.';
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        try {
            $database = new Database();
            $conn = $database->connect();

            $adminRepo      = new PdoAdminRepository($conn);
            $session        = new NativeSession();
            $attemptService = new PdoLoginAttemptService($conn, LOGIN_MAX_ATTEMPTS, LOGIN_LOCKOUT_MINUTES);
            $authService    = new AuthService($adminRepo, $session, $attemptService);

            if ($authService->isLockedOut($username, $ip)) {
                $error_message = 'Terlalu banyak percobaan login gagal. Silakan coba lagi nanti.';
            } elseif ($authService->attempt($username, $password, $ip)) {
                header('Location: dashboard.php');
                exit;
            } else {
                $error_message = 'Username atau password yang Anda masukkan salah.';
            }
        } catch (Throwable $e) {
            // TK-13: Tangkap Throwable tanpa bocor detail teknis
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