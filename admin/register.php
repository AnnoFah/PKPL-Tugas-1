<?php
/**
 * admin/register.php
 * Fitur: Registrasi akun admin baru (REQ-005, TC-FN-09..TC-FN-12, TK-06)
 */
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once '../config/database.php';
require_once '../config/app.php';

$error_message   = '';
$success_message = '';
$old             = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- Ambil & sanitasi input ---
    $username          = trim($_POST['username'] ?? '');
    $nama_lengkap      = trim($_POST['nama_lengkap'] ?? ($_POST['nama'] ?? ''));
    $password          = $_POST['password'] ?? '';
    $konfirmasi        = $_POST['konfirmasi_password'] ?? ($_POST['konfirmasi'] ?? '');
    $email             = trim($_POST['email'] ?? '');
    $invite_code_input = trim($_POST['invite_code'] ?? '');

    // Simpan old-input agar form tidak kosong saat error
    $old = [
        'username'     => $username,
        'nama_lengkap' => $nama_lengkap,
        'email'        => $email,
    ];

    // --- Normalisasi username ke lowercase (TK-06) ---
    $username_norm = strtolower($username);

    // --- Validasi invite code (jika dikonfigurasi) ---
    if (REGISTER_INVITE_CODE !== '' && $invite_code_input !== REGISTER_INVITE_CODE) {
        $error_message = 'kode undangan tidak valid';
    }

    // --- Validasi username ---
    if ($error_message === '') {
        if ($username_norm === '') {
            $error_message = 'username wajib diisi';
        } elseif (strlen($username_norm) < 4 || strlen($username_norm) > 50) {
            $error_message = 'username harus 4–50 karakter';
        } elseif (!preg_match('/^[a-z0-9_]+$/', $username_norm)) {
            $error_message = 'username hanya boleh huruf kecil, angka, dan underscore';
        }
    }

    // --- Validasi nama lengkap ---
    if ($error_message === '') {
        if ($nama_lengkap === '') {
            $error_message = 'nama lengkap wajib diisi';
        }
    }

    // --- Validasi password ---
    if ($error_message === '') {
        if (strlen($password) < 8) {
            $error_message = 'password minimal 8 karakter';
        }
    }

    // --- Validasi konfirmasi password ---
    if ($error_message === '') {
        if ($password !== $konfirmasi) {
            $error_message = 'konfirmasi tidak cocok';
        }
    }

    // --- Validasi email (opsional) ---
    if ($error_message === '' && $email !== '') {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = 'format email tidak valid';
        }
    }

    // --- Proses simpan ke database ---
    if ($error_message === '') {
        try {
            $db   = new Database();
            $conn = $db->connect();

            // Cek keunikan username
            $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ? LIMIT 1");
            $stmt->execute([$username_norm]);
            if ($stmt->fetch()) {
                $error_message = 'username sudah dipakai';
            }

            // Cek keunikan email (jika diisi)
            if ($error_message === '' && $email !== '') {
                $stmt = $conn->prepare("SELECT id FROM admin WHERE email = ? LIMIT 1");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error_message = 'email sudah terdaftar';
                }
            }

            // Insert admin baru
            if ($error_message === '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $email_val = ($email !== '') ? $email : null;

                $stmt = $conn->prepare(
                    "INSERT INTO admin (username, nama_lengkap, password, email)
                     VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$username_norm, $nama_lengkap, $hash, $email_val]);

                // Redirect ke login dengan pesan sukses
                header('Location: index.php?registered=1');
                exit;
            }
        } catch (PDOException $e) {
            $error_message = 'terjadi kesalahan pada sistem, coba lagi';
        }
    }
}

// Pesan sukses dari redirect (jika ada)
if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success_message = 'Akun berhasil dibuat. Silakan login.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Admin - RW 7 Temas</title>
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
            <h2>Daftar Akun Admin</h2>
            <p>Registrasi Pengurus RW 07 Kelurahan Temas</p>
        </div>

        <?php if ($success_message !== ''): ?>
            <div class="alert success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <?php if ($error_message !== ''): ?>
            <div class="alert error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">

            <div class="form-group">
                <label for="username">Username <span style="color:#ef4444">*</span></label>
                <input type="text" id="username" name="username"
                       value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                       minlength="4" maxlength="50" placeholder="contoh: admin_temas" required>
                <small>4–50 karakter; huruf kecil, angka, underscore</small>
            </div>

            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <span style="color:#ef4444">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap"
                       value="<?php echo htmlspecialchars($old['nama_lengkap'] ?? ''); ?>"
                       maxlength="100" placeholder="Nama lengkap pengurus" required>
            </div>

            <div class="form-group">
                <label for="password">Password <span style="color:#ef4444">*</span></label>
                <input type="password" id="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required>
                <small>Minimal 8 karakter</small>
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password <span style="color:#ef4444">*</span></label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" minlength="8" placeholder="Ulangi password" required>
            </div>

            <div class="form-group">
                <label for="email">Email <span style="color:#64748b">(opsional)</span></label>
                <input type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                       maxlength="100" placeholder="alamat@email.com">
            </div>

            <?php if (REGISTER_INVITE_CODE !== ''): ?>
            <div class="form-group">
                <label for="invite_code">Kode Undangan <span style="color:#ef4444">*</span></label>
                <input type="text" id="invite_code" name="invite_code" placeholder="Masukkan kode undangan pengurus" required>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn">Daftar Akun Admin</button>
        </form>

        <p style="margin-top:1.5rem;text-align:center;font-size:0.88rem;color:var(--text-muted);">
            Sudah punya akun? <a href="index.php" style="font-weight:600;color:var(--primary-600);">Login di sini</a>
        </p>

        <div style="margin-top: 1.2rem; text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
            <a href="../index.php" style="font-size: 0.84rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 0.3rem;">
                &larr; Kembali ke Website Utama RW 07
            </a>
        </div>
    </div>

</body>
</html>
