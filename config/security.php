<?php
/**
 * config/security.php
 * Helper Keamanan: CSRF Protection (TK-14)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Mendapatkan token CSRF sesi saat ini, atau membuat baru jika belum ada.
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Menghasilkan input field tersembunyi berisi token CSRF untuk formulir HTML.
 */
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Memverifikasi validitas token CSRF dari request.
 * Mendukung pembacaan dari parameter POST atau header HTTP X-CSRF-TOKEN.
 */
function csrf_verify(?string $token = null): bool {
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    }
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
