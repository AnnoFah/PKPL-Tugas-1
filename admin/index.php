<?php
// Mulai session di baris paling atas
session_start();

// Jika admin sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Panggil file koneksi database
// Gunakan ../ karena file database.php berada satu tingkat di atas folder admin
require_once '../config/database.php';

$error_message = '';

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $conn = $database->connect();
    
    // Ambil data dari form
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Cari admin di database berdasarkan username
    try {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verifikasi password
        if ($admin && password_verify($password, $admin['password'])) {
            // Jika password benar, buat session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama'] = $admin['nama_lengkap'];
            
            // Arahkan ke dashboard
            header('Location: dashboard.php');
            exit;
        } else {
            // Jika username atau password salah
            $error_message = 'Username atau password yang Anda masukkan salah.';
        }
    } catch (PDOException $e) {
        $error_message = 'Terjadi kesalahan pada sistem.';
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
        
        <?php if (!empty($error_message)): ?>
            <div class="alert error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form action="index.php" method="POST">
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
    </div>

</body>
</html>