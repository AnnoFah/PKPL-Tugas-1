<?php
/**
 * scripts/buat_fixture_upload.php
 *
 * Menghasilkan berkas fixture untuk pengujian upload (BVA, Equivalence Partitioning, & Security).
 * Berkas disimpan di direktori tests/fixtures/ yang diabaikan oleh git (.gitignore).
 *
 * Format berkas yang dihasilkan:
 * - PNG valid ukuran: 100 byte, 101 byte, 1.000.000 byte, 1.999.998 byte, 1.999.999 byte
 * - JPG valid ukuran: 500 KB (500.000 byte), 2.500.000 byte
 * - GIF valid
 * - PDF valid
 * - shell.php (harmless)
 *
 * Eksekusi: php scripts/buat_fixture_upload.php
 */

$targetDir = __DIR__ . '/../tests/fixtures';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

/**
 * Helper untuk membungkus chunk PNG dengan panjang, tipe, data, dan CRC32
 */
function buat_png_chunk(string $type, string $data): string {
    return pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));
}

/**
 * Membuat file PNG valid 1x1 dengan ukuran byte yang presisi menggunakan ancillary chunk tEXt
 */
function buat_png_presisi(int $targetBytes): string {
    $header = "\x89PNG\r\n\x1a\n";
    $ihdr = buat_png_chunk('IHDR', pack('NNCCCCC', 1, 1, 8, 0, 0, 0, 0)); // 1x1 8-bit grayscale
    $idat = buat_png_chunk('IDAT', gzcompress("\x00\x00", 9));
    $iend = buat_png_chunk('IEND', '');

    $baseLength = strlen($header . $ihdr . $idat . $iend); // 67 bytes
    $extraNeeded = $targetBytes - $baseLength;

    if ($extraNeeded < 14) {
        throw new InvalidArgumentException("Target ukuran PNG terlalu kecil (minimal " . ($baseLength + 14) . " byte)");
    }

    // Format chunk tEXt: 4 byte length + 4 byte 'tEXt' + data + 4 byte CRC = data_length + 12
    $dataLength = $extraNeeded - 12;
    $keyword = "c\0"; // null-terminated keyword (2 bytes)
    $textLength = $dataLength - strlen($keyword);
    $chunkData = $keyword . str_repeat('X', $textLength);

    $textChunk = buat_png_chunk('tEXt', $chunkData);

    $png = $header . $ihdr . $idat . $textChunk . $iend;
    if (strlen($png) !== $targetBytes) {
        throw new RuntimeException("Gagal menghasilkan PNG dengan ukuran tepat $targetBytes byte (aktual: " . strlen($png) . ")");
    }
    return $png;
}

/**
 * Membuat file JPEG valid dengan ukuran byte yang presisi menggunakan COM marker
 */
function buat_jpg_presisi(int $targetBytes): string {
    $im = imagecreatetruecolor(10, 10);
    ob_start();
    imagejpeg($im, null, 75);
    $base = ob_get_clean();
    imagedestroy($im);

    $soi = substr($base, 0, 2); // SOI marker: \xFF\xD8
    $rest = substr($base, 2);
    $needed = $targetBytes - strlen($base);

    if ($needed < 0) {
        throw new InvalidArgumentException("Target ukuran JPEG lebih kecil dari base image (" . strlen($base) . " byte)");
    }

    $comments = '';
    while ($needed > 0) {
        $chunkLen = min($needed, 65535);
        if ($chunkLen < 4) {
            throw new RuntimeException("Sisa byte COM marker terlalu kecil (< 4 byte)");
        }
        $payloadLen = $chunkLen - 4;
        $comments .= "\xFF\xFE" . pack('n', $payloadLen + 2) . str_repeat('A', $payloadLen);
        $needed -= $chunkLen;
    }

    $final = $soi . $comments . $rest;
    if (strlen($final) !== $targetBytes) {
        throw new RuntimeException("Gagal menghasilkan JPEG dengan ukuran tepat $targetBytes byte (aktual: " . strlen($final) . ")");
    }
    return $final;
}

echo "=== MEMBUAT FIXTURE UPLOAD PENGUJIAN SQA ===\n";
echo "Direktori target: $targetDir\n\n";

$files = [];

// 1. PNG ukuran presisi
$pngSizes = [
    'valid_100b.png'      => 100,
    'valid_101b.png'      => 101,
    'valid_1mb.png'       => 1000000,
    'valid_1999998b.png'  => 1999998,
    'valid_1999999b.png'  => 1999999,
];

foreach ($pngSizes as $name => $size) {
    $content = buat_png_presisi($size);
    $path = $targetDir . '/' . $name;
    file_put_contents($path, $content);
    $files[$name] = [
        'path' => $path,
        'size' => filesize($path),
        'mime' => (getimagesize($path)['mime'] ?? 'unknown'),
    ];
}

// 2. JPG ukuran presisi
$jpgSizes = [
    'valid_500kb.jpg'      => 500000,
    'oversize_2500kb.jpg'  => 2500000,
];

foreach ($jpgSizes as $name => $size) {
    $content = buat_jpg_presisi($size);
    $path = $targetDir . '/' . $name;
    file_put_contents($path, $content);
    $files[$name] = [
        'path' => $path,
        'size' => filesize($path),
        'mime' => (getimagesize($path)['mime'] ?? 'unknown'),
    ];
}

// 3. GIF valid (1x1 transparan)
$gifContent = "GIF89a\x01\x00\x01\x00\x80\x00\x00\xFF\xFF\xFF\x00\x00\x00!\xF9\x04\x01\x00\x00\x00\x00,\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;";
$gifPath = $targetDir . '/valid.gif';
file_put_contents($gifPath, $gifContent);
$files['valid.gif'] = [
    'path' => $gifPath,
    'size' => filesize($gifPath),
    'mime' => (getimagesize($gifPath)['mime'] ?? 'unknown'),
];

// 4. PDF valid (minimalist PDF 1.4)
$pdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 3 3]>>endobj\nxref\n0 4\n0000000000 65535 f\n0000000010 00000 n\n0000000053 00000 n\n0000000102 00000 n\ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n149\n%%EOF\n";
$pdfPath = $targetDir . '/valid.pdf';
file_put_contents($pdfPath, $pdfContent);
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$pdfMime = finfo_file($finfo, $pdfPath);
$files['valid.pdf'] = [
    'path' => $pdfPath,
    'size' => filesize($pdfPath),
    'mime' => $pdfMime,
];

// 5. Harmless shell.php
$shellContent = "<?php\n// Harmless test fixture untuk pengujian validasi ekstensi upload\necho 'HARMLESS_FIXTURE_TEST';\n";
$shellPath = $targetDir . '/shell.php';
file_put_contents($shellPath, $shellContent);
$files['shell.php'] = [
    'path' => $shellPath,
    'size' => filesize($shellPath),
    'mime' => finfo_file($finfo, $shellPath),
];
finfo_close($finfo);

// Tampilkan ringkasan pembuatan
printf("%-22s | %-12s | %-20s\n", "Nama Berkas", "Ukuran Byte", "MIME Type");
echo str_repeat("-", 60) . "\n";
foreach ($files as $name => $meta) {
    printf("%-22s | %10d B | %-20s\n", $name, $meta['size'], $meta['mime']);
}

echo "\nSukses: Seluruh fixture berhasil dibuat di tests/fixtures/\n";
