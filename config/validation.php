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
