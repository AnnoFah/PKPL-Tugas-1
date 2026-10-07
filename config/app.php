<?php
/**
 * Konfigurasi Aplikasi
 * Konstanta global untuk fitur autentikasi tambahan (Fase 2: REQ-005, REQ-006).
 */

date_default_timezone_set('Asia/Jakarta');

// -----------------------------------------------------------------------
// Register – Invite Code
// Kosongkan jika registrasi terbuka tanpa kode undangan.
// Isi string (misal: 'RAHASIA123') agar calon admin wajib memasukkannya.
// -----------------------------------------------------------------------
define('REGISTER_INVITE_CODE', '');

// -----------------------------------------------------------------------
// Mail Driver
//   'log'  → tulis ke storage/mail.log (default, tidak kirim email nyata)
//   'mail' → gunakan fungsi PHP mail()
// -----------------------------------------------------------------------
define('MAIL_DRIVER', 'log');

// -----------------------------------------------------------------------
// Basis URL aplikasi (dipakai di tautan reset password)
// Sesuaikan jika nama virtual-host berbeda.
// -----------------------------------------------------------------------
if (!defined('BASE_URL')) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir    = $script !== '' ? dirname(dirname($script)) : '';
    $base   = ($dir !== '' && $dir !== '/' && $dir !== '\\') ? rtrim($dir, '/\\') : '';
    define('BASE_URL', $scheme . '://' . $host . $base);
}
