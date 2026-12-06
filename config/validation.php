<?php
/**
 * config/validation.php
 * Sentral Validasi BVA, EP, dan Nilai Numerik (Fase 4 - REQ-009, REQ-012, REQ-013, REQ-016, REQ-017)
 */

/**
 * Validasi form UMKM sesuai 13 TC-BVA dan 12 TC-EP.
 *
 * @param array $data Data $_POST
 * @param array|null $file Data $_FILES['gambar']
 * @return array ['valid' => bool, 'error' => string, 'data' => array]
 */
function validate_umkm_form(array $data, ?array $file = null): array {
    $valid_kategori = ['kuliner', 'kerajinan', 'hiburan', 'jasa', 'toko'];
    $allowed_ext    = ['jpg', 'jpeg', 'png'];
    $allowed_mimes  = ['image/jpeg', 'image/png'];
    $error          = '';

    $nama_usaha = trim($data['nama_usaha'] ?? '');
    $kategori   = trim($data['kategori'] ?? '');
    $pemilik    = trim($data['pemilik'] ?? '');
    $alamat     = trim($data['alamat'] ?? '');
    $kontak     = trim($data['kontak'] ?? '');
    $email      = trim($data['email'] ?? '');
    $status     = in_array($data['status'] ?? '', ['aktif', 'nonaktif'], true) ? $data['status'] : 'aktif';

    // 1. Validasi file upload (jika ada file diunggah)
    if ($file !== null && isset($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            $error = "Ukuran file terlalu besar. Maksimal 2MB.";
        } elseif ($file['error'] === UPLOAD_ERR_OK) {
            $file_ext  = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
            $file_size = (int)($file['size'] ?? 0);
            $tmp_path  = $file['tmp_name'] ?? '';

            if (!in_array($file_ext, $allowed_ext, true)) {
                $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
            } elseif ($file_size >= 2000000) {
                // TC-EP-12 & TC-BVA-11/12 (maksimal diterima 1.999.999 byte, >= 2.000.000 ditolak)
                $error = "Ukuran file terlalu besar. Maksimal 2MB.";
            } else {
                if ($tmp_path !== '' && file_exists($tmp_path)) {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime  = $finfo->file($tmp_path);
                    if (!in_array($mime, $allowed_mimes, true) || @getimagesize($tmp_path) === false) {
                        $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.";
                    }
                }
            }
        } else {
            $error = "Gagal mengunggah file gambar.";
        }
    }

    // 2. Validasi field teks server-side (BVA & EP)
    if ($error === '') {
        if ($nama_usaha === '' || $kategori === '') {
            // TC-EP-06: Wajib isi nama usaha dan kategori
            $error = "Nama Usaha dan Kategori wajib diisi.";
        } elseif (mb_strlen($nama_usaha, 'UTF-8') > 100) {
            // TC-EP-07 & TC-BVA-01..04: Batas maksimal 100 karakter
            $error = "Nama Usaha maksimal 100 karakter.";
        } elseif (!in_array($kategori, $valid_kategori, true)) {
            // TC-EP-10: Kategori harus salah satu dari 5 enum
            $error = "Kategori tidak valid.";
        } elseif ($kontak !== '' && mb_strlen($kontak, 'UTF-8') > 20) {
            // TC-EP-08 & TC-BVA-05..08: Batas maksimal 20 karakter
            $error = "Kontak maksimal 20 karakter.";
        } elseif ($kontak !== '' && !preg_match('/^[0-9]+$/', $kontak)) {
            $error = "Nomor kontak hanya boleh berisi angka.";
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // TC-EP-09: Validasi format email
            $error = "Format email tidak valid.";
        }
    }

    return [
        'valid' => ($error === ''),
        'error' => $error,
        'data'  => [
            'nama_usaha' => $nama_usaha,
            'kategori'   => $kategori,
            'pemilik'    => $pemilik,
            'alamat'     => $alamat,
            'kontak'     => $kontak,
            'email'      => $email,
            'status'     => $status,
        ]
    ];
}

/**
 * Validasi bilangan bulat tidak negatif (TCON-40, TCON-42, REQ-016, REQ-017).
 *
 * @param mixed $value
 * @return bool
 */
function is_non_negative_integer($value): bool {
    if (is_int($value)) {
        return $value >= 0;
    }
    $str = trim((string)$value);
    return ctype_digit($str) && (int)$str >= 0;
}

/**
 * Validasi form register admin (REQ-005, TCON-09..13).
 *
 * @param array $data Data $_POST
 * @return array ['valid' => bool, 'error' => string, 'data' => array]
 */
function validate_register_input(array $data): array {
    $username_raw = trim($data['username'] ?? '');
    $username     = strtolower($username_raw);
    $nama         = trim($data['nama_lengkap'] ?? '');
    $password     = $data['password'] ?? '';
    $konfirmasi   = $data['konfirmasi_password'] ?? '';
    $email        = trim($data['email'] ?? '');
    $error        = '';

    if ($username === '' || $nama === '' || $password === '' || $konfirmasi === '') {
        $error = "Semua field wajib diisi.";
    } elseif (strlen($username) < 4 || strlen($username) > 50 || !preg_match('/^[a-z0-9_]+$/', $username)) {
        $error = "Username harus 4-50 karakter (hanya huruf, angka, underscore).";
    } elseif (strlen($password) < 8) {
        // TCON-10: Password minimal 8 karakter
        $error = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        // TCON-11: Konfirmasi password tidak cocok
        $error = "Konfirmasi password tidak cocok.";
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // TCON-12: Format email tidak valid
        $error = "Format email tidak valid.";
    }

    return [
        'valid' => ($error === ''),
        'error' => $error,
        'data'  => [
            'username'     => $username,
            'nama_lengkap' => $nama,
            'password'     => $password,
            'email'        => $email !== '' ? $email : null,
        ]
    ];
}

/**
 * Validasi status record reset password (REQ-006, TCON-14..15).
 *
 * @param array|null $record Data record dari tabel password_resets
 * @param int|null $currentTime Timestamp waktu saat ini (opsional untuk testing)
 * @return array ['valid' => bool, 'reason' => string]
 */
function validate_reset_token_record(?array $record, ?int $currentTime = null): array {
    if ($record === null) {
        return ['valid' => false, 'reason' => 'not_found'];
    }

    if (!empty($record['used_at'])) {
        return ['valid' => false, 'reason' => 'already_used'];
    }

    $now = $currentTime ?? time();
    $expiresAt = strtotime($record['expires_at'] ?? '1970-01-01 00:00:00');

    if ($now > $expiresAt) {
        return ['valid' => false, 'reason' => 'expired'];
    }

    return ['valid' => true, 'reason' => 'valid'];
}

