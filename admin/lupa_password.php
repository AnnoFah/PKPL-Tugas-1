<?php
/**
 * admin/lupa_password.php
 * Fitur: Formulir Lupa Password (REQ-006, TC-FN-13..TC-FN-14, TCON-14)
 *
 * Aturan keamanan:
 *  - Tampilkan PESAN NETRAL yang SAMA untuk email terdaftar maupun tidak (TCON-14).
 *  - Token: random_bytes(32), simpan hash SHA-256, berlaku 30 menit, token lama diinvalidasi.
 *  - MAIL_DRIVER 'log' → tulis ke storage/mail.log (tidak kirim email nyata).
 *  - MAIL_DRIVER 'mail' → gunakan mail() PHP.
 */
session_start();

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once '../config/database.php';
require_once '../config/app.php';

$info_message = ''; // selalu pesan netral

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    // Validasi format email secara minimal
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Tetap tampilkan pesan netral (TCON-14)
        $info_message = 'Jika email tersebut terdaftar, tautan reset password telah dikirim.';
    } else {
        try {
            $db   = new Database();
            $conn = $db->connect();

            // Cari admin berdasarkan email
            $stmt = $conn->prepare("SELECT id, username FROM admin WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin) {
                // Invalidasi token lama yang belum dipakai
                $stmt = $conn->prepare(
                    "UPDATE password_resets SET used_at = NOW()
                     WHERE admin_id = ? AND used_at IS NULL"
                );
                $stmt->execute([$admin['id']]);

                // Buat token baru
                $token_raw  = bin2hex(random_bytes(32));   // 64-char hex string
                $token_hash = hash('sha256', $token_raw);
                $expires_at = date('Y-m-d H:i:s', time() + 1800); // 30 menit

                $stmt = $conn->prepare(
                    "INSERT INTO password_resets (admin_id, token_hash, expires_at, created_at)
                     VALUES (?, ?, ?, NOW())"
                );
                $stmt->execute([$admin['id'], $token_hash, $expires_at]);

                // Bangun tautan reset
                $reset_link = BASE_URL . '/admin/reset_password.php?token=' . urlencode($token_raw);

                // Kirim / log email
                _send_reset_email($email, $admin['username'], $reset_link);
            }

            // SELALU tampilkan pesan netral yang sama (TCON-14)
            $info_message = 'Jika email tersebut terdaftar, tautan reset password telah dikirim.';

        } catch (PDOException $e) {
            // Pesan netral tetap; jangan bocorkan error internal
            $info_message = 'Jika email tersebut terdaftar, tautan reset password telah dikirim.';
        }
    }
}

// -----------------------------------------------------------------------
// Helper: kirim atau log email reset password
// -----------------------------------------------------------------------
function _send_reset_email(string $to, string $username, string $reset_link): void
{
    $subject = 'Reset Password - Panel Admin RW 7 Temas';
    $body    = "Halo {$username},\n\n"
             . "Klik tautan berikut untuk mereset password Anda (berlaku 30 menit):\n"
             . $reset_link . "\n\n"
             . "Jika Anda tidak meminta ini, abaikan email ini.\n\n"
             . "Salam,\nPanel Admin RW 7 Temas";

    if (MAIL_DRIVER === 'mail') {
        $headers = "From: no-reply@rw7temas.desa.id\r\n"
                 . "Content-Type: text/plain; charset=UTF-8\r\n";
        mail($to, $subject, $body, $headers);
    } else {
        // Default: tulis ke storage/mail.log
        $log_dir  = dirname(__DIR__) . '/storage';
        $log_file = $log_dir . '/mail.log';

        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }

        $entry = str_repeat('-', 60) . "\n"
               . 'Date   : ' . date('Y-m-d H:i:s') . "\n"
               . 'To     : ' . $to . "\n"
               . 'Subject: ' . $subject . "\n"
               . 'Body   :' . "\n" . $body . "\n\n";

        file_put_contents($log_file, $entry, FILE_APPEND | LOCK_EX);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - RW 7 Temas</title>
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
            <h2>Lupa Password</h2>
            <p>Masukkan alamat email akun pengurus yang terdaftar untuk menerima tautan pemulihan sandi</p>
        </div>

        <?php if ($info_message !== ''): ?>
            <div class="alert success"><?php echo htmlspecialchars($info_message); ?></div>
        <?php endif; ?>

        <?php if ($info_message === ''): ?>
        <form action="lupa_password.php" method="POST">
            <div class="form-group">
                <label for="email">Alamat Email Terdaftar</label>
                <input type="email" id="email" name="email"
                       maxlength="100" placeholder="nama@temas.desa.id" required autofocus>
            </div>
            <button type="submit" class="btn">Kirim Tautan Reset Password</button>
        </form>
        <?php endif; ?>

        <p style="margin-top:1.5rem;text-align:center;font-size:0.88rem;">
            <a href="index.php" style="font-weight:600;color:var(--primary-600);">&larr; Kembali ke Halaman Login</a>
        </p>

        <div style="margin-top: 1.2rem; text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <a href="../index.php" style="font-size: 0.84rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 0.3rem;">
                &larr; Kembali ke Website Utama RW 07
            </a>
        </div>
    </div>

</body>
</html>

