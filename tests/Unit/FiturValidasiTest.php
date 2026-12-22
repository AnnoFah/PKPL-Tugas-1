<?php
namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Unit test white-box (Statement + Branch Coverage) untuk fungsi validasi
 * FS-002 Register, FS-003 Forgot Password, FS-004 Berita, FS-005 UMKM,
 * dan FS-007 Konten Tentang. Pola Arrange - Act - Assert.
 */
class FiturValidasiTest extends TestCase
{
    // ---------------- FS-002 Register ----------------
    public static function registerCases(): array
    {
        $ok = ['username' => 'warga01', 'nama_lengkap' => 'Warga Satu', 'password' => 'Rahasia123',
               'konfirmasi_password' => 'Rahasia123', 'email' => 'warga@temas.id'];
        return [
            'TC-REG-01 data valid'          => [$ok, true, ''],
            'TC-REG-02 nama kosong'         => [['nama_lengkap' => ''] + $ok, false, 'Semua field wajib diisi.'],
            'TC-REG-03 username 3 karakter' => [['username' => 'adm'] + $ok, false, 'Username harus 4-50 karakter (hanya huruf, angka, underscore).'],
            'TC-REG-04 password 7 karakter' => [['password' => 'Admin12', 'konfirmasi_password' => 'Admin12'] + $ok, false, 'Password minimal 8 karakter.'],
            'TC-REG-05 konfirmasi beda'     => [['konfirmasi_password' => 'Rahasia124'] + $ok, false, 'Konfirmasi password tidak cocok.'],
            'TC-REG-06 email salah'         => [['email' => 'bukan-email'] + $ok, false, 'Format email tidak valid.'],
        ];
    }

    #[DataProvider('registerCases')]
    public function testRegister(array $input, bool $valid, string $error): void
    {
        // Arrange: data dari data provider
        // Act
        $result = validate_register_input($input);
        // Assert
        $this->assertSame($valid, $result['valid']);
        $this->assertSame($error, $result['error']);
    }

    // ---------------- FS-003 Forgot Password ----------------
    public static function tokenCases(): array
    {
        $now = 1_800_000_000;
        $aktif = date('Y-m-d H:i:s', $now + 600);
        return [
            'TC-RST-01 token tidak ada'  => [null, $now, false, 'not_found'],
            'TC-RST-02 token terpakai'   => [['used_at' => $aktif, 'expires_at' => $aktif], $now, false, 'already_used'],
            'TC-RST-03 token kedaluwarsa'=> [['used_at' => null, 'expires_at' => date('Y-m-d H:i:s', $now - 1)], $now, false, 'expired'],
            'TC-RST-04 token valid'      => [['used_at' => null, 'expires_at' => $aktif], $now, true, 'valid'],
        ];
    }

    #[DataProvider('tokenCases')]
    public function testResetToken(?array $record, int $now, bool $valid, string $reason): void
    {
        // Act
        $result = validate_reset_token_record($record, $now);
        // Assert
        $this->assertSame(['valid' => $valid, 'reason' => $reason], $result);
    }

    // ---------------- FS-004 Berita (ringkasan otomatis) ----------------
    public static function excerptCases(): array
    {
        return [
            'TC-EXC-01 teks pendek'        => ['Kerja bakti', 20, 'Kerja bakti'],
            'TC-EXC-02 dipotong di spasi'  => ['Kerja bakti warga RW', 14, 'Kerja bakti...'],
            'TC-EXC-03 tanpa spasi'        => ['abcdefghij', 4, 'abcd...'],
        ];
    }

    #[DataProvider('excerptCases')]
    public function testExcerptBerita(string $text, int $limit, string $expected): void
    {
        // Act
        $result = get_excerpt($text, $limit);
        // Assert
        $this->assertSame($expected, $result);
    }

    // ---------------- FS-005 UMKM ----------------
    private array $tmpFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->tmpFiles as $f) {
            @unlink($f);
        }
    }

    private function tmp(string $content): string
    {
        $path = tempnam(sys_get_temp_dir(), 'umkm');
        file_put_contents($path, $content);
        return $this->tmpFiles[] = $path;
    }

    public static function umkmCases(): array
    {
        $ok = ['nama_usaha' => 'Warung Bu Siti', 'kategori' => 'kuliner', 'kontak' => '081234567890', 'email' => 'siti@temas.id'];
        $file = fn (array $o = []) => $o + ['name' => 'foto.png', 'size' => 1000, 'error' => UPLOAD_ERR_OK, 'tmp_name' => ''];
        $type = 'Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.';
        $big  = 'Ukuran file terlalu besar. Maksimal 2MB.';
        return [
            'TC-UMK-01 valid tanpa file'   => [$ok, null, null, ''],
            'TC-UMK-02 error INI_SIZE'     => [$ok, $file(['error' => UPLOAD_ERR_INI_SIZE]), null, $big],
            'TC-UMK-03 upload terputus'    => [$ok, $file(['error' => UPLOAD_ERR_PARTIAL]), null, 'Gagal mengunggah file gambar.'],
            'TC-UMK-04 ekstensi gif'       => [$ok, $file(['name' => 'foto.gif']), null, $type],
            'TC-UMK-05 ukuran 2000000'     => [$ok, $file(['size' => 2000000]), null, $big],
            'TC-UMK-06 png asli'           => [$ok, $file(), 'png', ''],
            'TC-UMK-07 png palsu'          => [$ok, $file(), 'teks', $type],
            'TC-UMK-08 tmp_name kosong'    => [$ok, $file(), null, ''],
            'TC-UMK-09 nama kosong'        => [['nama_usaha' => ''] + $ok, null, null, 'Nama Usaha dan Kategori wajib diisi.'],
            'TC-UMK-10 nama 101 karakter'  => [['nama_usaha' => str_repeat('a', 101)] + $ok, null, null, 'Nama Usaha maksimal 100 karakter.'],
            'TC-UMK-11 kategori salah'     => [['kategori' => 'otomotif'] + $ok, null, null, 'Kategori tidak valid.'],
            'TC-UMK-12 kontak 21 digit'    => [['kontak' => str_repeat('1', 21)] + $ok, null, null, 'Kontak maksimal 20 karakter.'],
            'TC-UMK-13 kontak ada huruf'   => [['kontak' => '08abc'] + $ok, null, null, 'Nomor kontak hanya boleh berisi angka.'],
            'TC-UMK-14 email salah'        => [['email' => 'siti-at-temas'] + $ok, null, null, 'Format email tidak valid.'],
            'TC-UMK-15 NO_FILE'            => [$ok, $file(['error' => UPLOAD_ERR_NO_FILE]), null, ''],
        ];
    }

    #[DataProvider('umkmCases')]
    public function testUmkm(array $input, ?array $file, ?string $isi, string $error): void
    {
        // Arrange: siapkan berkas sementara bila kasus membutuhkannya
        if ($isi !== null) {
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
            $file['tmp_name'] = $this->tmp($isi === 'png' ? $png : 'bukan gambar');
        }
        // Act
        $result = validate_umkm_form($input, $file);
        // Assert
        $this->assertSame($error, $result['error']);
        $this->assertSame($error === '', $result['valid']);
    }

    // ---------------- FS-007 Konten Tentang (urutan tampil) ----------------
    public static function urutanCases(): array
    {
        return [
            'TC-URT-01 integer 5'   => [5, true],
            'TC-URT-02 string -1'   => ['-1', false],
            'TC-URT-03 string 10'   => ['10', true],
        ];
    }

    #[DataProvider('urutanCases')]
    public function testUrutanTampil(mixed $value, bool $expected): void
    {
        // Act
        $result = is_non_negative_integer($value);
        // Assert
        $this->assertSame($expected, $result);
    }
}
