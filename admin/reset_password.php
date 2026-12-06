<?php
/**
 * admin/reset_password.php
 * Fitur: Reset Password via token (REQ-006, TC-FN-15, TCON-15)
 *
 * Aturan:
 *  - Token tidak valid / expired / sudah dipakai → pesan "tautan tidak valid atau kedaluwarsa"
 *    + link "Ajukan reset password baru" (TCON-15)
 *  - Password baru min 8 karakter + konfirmasi
 *  - Sukses → tandai used_at, redirect login + pesan sukses
 */
session_start();

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once '../config/database.php';
require_once '../config/app.php';

$token_raw     = trim($_GET['token'] ?? ($_POST['token'] ?? ''));
$error_message = '';
$token_valid   = false;
$reset_row     = null;

// -----------------------------------------------------------------------
// Validasi token dari query-string atau post body
// -----------------------------------------------------------------------
if ($token_raw === '') {
    $error_message = 'tautan tidak valid atau kedaluwarsa';
} else {
    try {
        $db          = new Database();
        $conn        = $db->connect();
        $token_hash  = hash('sha256', $token_raw);

        $stmt = $conn->prepare(
            "SELECT pr.id, pr.admin_id, pr.expires_at, pr.used_at
             FROM password_resets pr
             WHERE pr.token_hash = ?
             LIMIT 1"
        );
        $stmt->execute([$token_hash]);
        $reset_row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reset_row) {
            $error_message = 'tautan tidak valid atau kedaluwarsa';
        } elseif ($reset_row['used_at'] !== null) {
            $error_message = 'tautan tidak valid atau kedaluwarsa';
        } elseif (strtotime($reset_row['expires_at']) < time()) {
            $error_message = 'tautan tidak valid atau kedaluwarsa';
        } else {
            $token_valid = true;
        }
    } catch (PDOException $e) {
        $error_message = 'terjadi kesalahan pada sistem, coba lagi';
    }
}

// -----------------------------------------------------------------------
// Proses form ganti password (POST)
// -----------------------------------------------------------------------
$success_message = '';

if ($token_valid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? ($_POST['konfirmasi'] ?? '');

    if (strlen($password) < 8) {
        $error_message = 'password minimal 8 karakter';
        $token_valid   = true; // form masih tampil
    } elseif ($password !== $konfirmasi) {
        $error_message = 'konfirmasi tidak cocok';
        $token_valid   = true;
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Update password admin
            $stmt = $conn->prepare(
                "UPDATE admin SET password = ? WHERE id = ?"
            );
            $stmt->execute([$hash, $reset_row['admin_id']]);

            // Tandai token sudah dipakai
            $stmt = $conn->prepare(
                "UPDATE password_resets SET used_at = NOW() WHERE id = ?"
            );
            $stmt->execute([$reset_row['id']]);

            // Redirect ke login dengan pesan sukses
            header('Location: index.php?reset=1');
            exit;
        } catch (PDOException $e) {
            $error_message = 'terjadi kesalahan pada sistem, coba lagi';
        }
    }
}

// Pesan sukses dari redirect (ditangani di index.php juga)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - RW 7 Temas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin-style.css">
    <link rel="icon" type="image/png" href="../assets/images/logo-rw7.png">
</head>
<body class="login-body">

    <div class="login-container">
        <div class="login-brand-header">
            <div class="login-brand-logo">
                <img src="../assets/images/logo-rw7.png" alt="Logo RW 07" onerror="this.style.display='none'">
            </div>
            <h2>Reset Password</h2>
            <p>Perbarui kata sandi akun administrator RW 07</p>
        </div>

        <?php if (!$token_valid): ?>
            <!-- Token tidak valid / kedaluwarsa (TCON-15) -->
            <div class="alert error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
            <p style="text-align:center;margin-top:.8rem;">
                <a href="lupa_password.php" style="font-weight:600;color:var(--primary-600);">Ajukan reset password baru</a>
            </p>
            <p style="text-align:center;margin-top:.5rem;">
                <a href="index.php">&larr; Kembali ke Login</a>
            </p>

        <?php else: ?>
            <p style="text-align:center;color:var(--text-muted);margin-bottom:1.5rem;">Masukkan password baru Anda.</p>

            <?php if ($error_message !== ''): ?>
                <div class="alert error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <form action="reset_password.php?token=<?php echo urlencode($token_raw); ?>" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token_raw); ?>">
                <div class="form-group">
                    <label for="password">Password Baru <span style="color:#ef4444">*</span></label>
                    <input type="password" id="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required autofocus>
                    <small>Minimal 8 karakter</small>
                </div>
                <div class="form-group">
                    <label for="konfirmasi_password">Konfirmasi Password Baru <span style="color:#ef4444">*</span></label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" minlength="8" placeholder="Ulangi password baru" required>
                </div>
                <button type="submit" class="btn">Simpan Password Baru</button>
            </form>

            <p style="margin-top:1.5rem;text-align:center;">
                <a href="index.php" style="font-weight:600;color:var(--primary-600);">&larr; Kembali ke Login</a>
            </p>
        <?php endif; ?>

        <div style="margin-top: 1.2rem; text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <a href="../index.php" style="font-size: 0.84rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 0.3rem;">
                &larr; Kembali ke Website Utama RW 07
            </a>
        </div>
    </div>

</body>
</html>
