<?php
namespace Tests\Integration;

use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Integration test FS-004 Berita, FS-006 Fasilitas, FS-007 Konten Tentang, FS-008 Pengaturan.
 * Logika fitur ini menyatu dengan halaman PHP (query, header, HTML), sehingga diuji lewat HTTP
 * ke server lokal dan database rw7_temas. Syarat: MySQL menyala. Server PHP dijalankan otomatis.
 * Data uji berawalan "UJI-IT" dan dihapus kembali setelah tiap test.
 */
class AdminFiturTest extends TestCase
{
    private const BASE = 'http://127.0.0.1:8123';
    private static $server;
    private static \CurlHandle $curl;
    private static PDO $db;

    public static function setUpBeforeClass(): void
    {
        $root = dirname(__DIR__, 2);
        $null = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        self::$server = proc_open([PHP_BINARY, '-S', '127.0.0.1:8123', '-t', $root],
            [1 => ['file', $null, 'w'], 2 => ['file', $null, 'w']], $pipes);
        for ($i = 0; $i < 50; $i++) {
            if ($s = @fsockopen('127.0.0.1', 8123)) { fclose($s); break; }
            usleep(100000);
        }
        self::$db = (new \Database())->connect();
        self::$curl = curl_init();
        curl_setopt_array(self::$curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => '']);
        [$status] = self::request('/admin/index.php', [
            'username' => getenv('ADMIN_USER') ?: 'admin',
            'password' => getenv('ADMIN_PASS') ?: 'admin123',
        ]);
        self::assertSame(302, $status, 'Login admin gagal; cek kredensial atau tunggu jika terkunci.');
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$server);
    }

    protected function tearDown(): void
    {
        self::$db->exec("DELETE FROM berita WHERE judul LIKE 'UJI-IT%'");
        self::$db->exec("DELETE FROM fasilitas WHERE nama LIKE 'UJI-IT%'");
        self::$db->exec("DELETE FROM kegiatan_rutin WHERE nama_kegiatan LIKE 'UJI-IT%'");
    }

    private static function request(string $path, ?array $post = null): array
    {
        curl_setopt(self::$curl, CURLOPT_URL, self::BASE . $path);
        if ($post === null) {
            curl_setopt(self::$curl, CURLOPT_HTTPGET, true);
        } else {
            $multipart = (bool) array_filter($post, fn ($v) => $v instanceof \CURLFile);
            curl_setopt(self::$curl, CURLOPT_POSTFIELDS, $multipart ? $post : http_build_query($post));
        }
        $body = (string) curl_exec(self::$curl);
        return [curl_getinfo(self::$curl, CURLINFO_RESPONSE_CODE), $body];
    }

    /** POST form admin dengan token CSRF yang diambil dari halaman form. */
    private function submit(string $page, array $data): array
    {
        [, $html] = self::request($page);
        $this->assertSame(1, preg_match('/name="csrf_token" value="([a-f0-9]+)"/', $html, $m));
        return self::request($page, $data + ['csrf_token' => $m[1]]);
    }

    private function row(string $sql, array $args): array|false
    {
        $stmt = self::$db->prepare($sql);
        $stmt->execute($args);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ---------------- FS-004 Berita ----------------
    public function testBrt01SimpanBeritaValid(): void
    {
        // Arrange
        $data = ['judul' => 'UJI-IT Kerja Bakti', 'konten' => 'Isi berita uji.', 'status' => 'draft'];
        // Act
        [$status] = $this->submit('/admin/berita_form.php', $data);
        // Assert
        $this->assertSame(302, $status);
        $row = $this->row('SELECT slug, status FROM berita WHERE judul = ?', [$data['judul']]);
        $this->assertSame(['slug' => 'uji-it-kerja-bakti', 'status' => 'draft'], $row);
    }

    public function testBrt02JudulKosongDitolak(): void
    {
        // Act
        [$status, $body] = $this->submit('/admin/berita_form.php', ['judul' => '', 'konten' => 'x']);
        // Assert
        $this->assertSame(200, $status);
        $this->assertStringContainsString('Judul dan Konten wajib diisi.', $body);
    }

    // ---------------- FS-006 Fasilitas ----------------
    public function testFas01TambahDanUbahFasilitas(): void
    {
        // Arrange
        $data = ['nama' => 'UJI-IT Balai', 'kategori' => 'Ibadah', 'deskripsi' => 'uji', 'status' => 'aktif'];
        // Act
        [$s1] = $this->submit('/admin/fasilitas_form.php', $data);
        $id = $this->row('SELECT id FROM fasilitas WHERE nama = ?', [$data['nama']])['id'];
        [$s2] = $this->submit("/admin/fasilitas_form.php?id=$id", ['id' => $id, 'status' => 'perbaikan'] + $data);
        // Assert
        $this->assertSame([302, 302], [$s1, $s2]);
        $this->assertSame('perbaikan', $this->row('SELECT status FROM fasilitas WHERE id = ?', [$id])['status']);
    }

    public function testFas02NamaKosongDitolak(): void
    {
        // Act
        [$status, $body] = $this->submit('/admin/fasilitas_form.php', ['nama' => ' ', 'kategori' => 'Ibadah']);
        // Assert
        $this->assertSame(200, $status);
        $this->assertStringContainsString('Nama Fasilitas dan Kategori wajib diisi.', $body);
    }

    public function testFas03CsrfSalahDitolak(): void
    {
        // Act
        [$status, $body] = self::request('/admin/fasilitas_form.php',
            ['nama' => 'UJI-IT Csrf', 'kategori' => 'Ibadah', 'csrf_token' => 'salah']);
        // Assert
        $this->assertSame(200, $status);
        $this->assertStringContainsString('Token keamanan tidak valid', $body);
        $this->assertFalse($this->row('SELECT id FROM fasilitas WHERE nama = ?', ['UJI-IT Csrf']));
    }

    // ---------------- FS-007 Konten Tentang (kegiatan rutin) ----------------
    public function testKgt01TambahDanUbahKegiatan(): void
    {
        // Arrange
        $data = ['nama_kegiatan' => 'UJI-IT Senam', 'urutan_tampilan' => '3'];
        // Act
        [$s1] = $this->submit('/admin/kegiatan_rutin_form.php', $data);
        $id = $this->row('SELECT id FROM kegiatan_rutin WHERE nama_kegiatan = ?', [$data['nama_kegiatan']])['id'];
        [$s2] = $this->submit("/admin/kegiatan_rutin_form.php?id=$id", ['id' => $id, 'urutan_tampilan' => '4'] + $data);
        // Assert
        $this->assertSame([302, 302], [$s1, $s2]);
        $this->assertEquals(4, $this->row('SELECT urutan_tampilan FROM kegiatan_rutin WHERE id = ?', [$id])['urutan_tampilan']);
    }

    public function testKgt02UrutanNegatifDitolak(): void
    {
        // Act
        [, $body] = $this->submit('/admin/kegiatan_rutin_form.php', ['nama_kegiatan' => 'UJI-IT Neg', 'urutan_tampilan' => '-1']);
        // Assert
        $this->assertStringContainsString('Urutan tampilan harus berupa bilangan bulat tidak negatif.', $body);
    }

    public function testKgt03NamaKosongDitolak(): void
    {
        // Act
        [, $body] = $this->submit('/admin/kegiatan_rutin_form.php', ['nama_kegiatan' => '', 'urutan_tampilan' => '1']);
        // Assert
        $this->assertStringContainsString('Nama Kegiatan wajib diisi.', $body);
    }

    public function testKgt04CsrfSalahDitolak(): void
    {
        // Act
        [, $body] = self::request('/admin/kegiatan_rutin_form.php', ['nama_kegiatan' => 'UJI-IT X', 'csrf_token' => 'salah']);
        // Assert
        $this->assertStringContainsString('Token keamanan tidak valid', $body);
    }

    // ---------------- FS-008 Pengaturan Website ----------------
    private function upload(string $isi, string $nama): array
    {
        $path = tempnam(sys_get_temp_dir(), 'set');
        file_put_contents($path, $isi);
        try {
            return $this->submit('/admin/pengaturan.php', ['gambar_sejarah' => new \CURLFile($path, '', $nama)]);
        } finally {
            @unlink($path);
        }
    }

    private function png(int $size = 0): string
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        return str_pad($png, $size, "\0");
    }

    private function setting(string $name): string
    {
        return (string) $this->row('SELECT nilai_setting AS v FROM konfigurasi WHERE nama_setting = ?', [$name])['v'];
    }

    public function testSet01SimpanTeks(): void
    {
        // Arrange: simpan nilai asli agar bisa dikembalikan
        $asli = $this->setting('visi_text');
        try {
            // Act
            [, $body] = $this->submit('/admin/pengaturan.php', ['visi_text' => 'UJI-IT visi']);
            // Assert
            $this->assertStringContainsString('Pengaturan berhasil disimpan.', $body);
            $this->assertSame('UJI-IT visi', $this->setting('visi_text'));
        } finally {
            self::$db->prepare("UPDATE konfigurasi SET nilai_setting = ? WHERE nama_setting = 'visi_text'")->execute([$asli]);
        }
    }

    public function testSet02EkstensiPdfDitolak(): void
    {
        // Act
        [, $body] = $this->upload('%PDF-1.4', 'berkas.pdf');
        // Assert
        $this->assertStringContainsString('tidak diizinkan', $body);
    }

    public function testSet03GambarPalsuDitolak(): void
    {
        // Act
        [, $body] = $this->upload('<?php echo 1;', 'shell.png');
        // Assert
        $this->assertStringContainsString('bukan file gambar yang valid', $body);
    }

    public function testSet04UkuranDuaJutaByteDitolak(): void
    {
        // Act
        [, $body] = $this->upload($this->png(2000000), 'besar.png');
        // Assert
        $this->assertStringContainsString('terlalu besar', $body);
    }

    public function testSet05UploadPngValid(): void
    {
        // Arrange: hanya dijalankan bila belum ada gambar, agar berkas asli tidak terhapus
        if ($this->setting('gambar_sejarah') !== '') {
            $this->markTestSkipped('gambar_sejarah sudah terisi; upload sukses dilewati supaya gambar asli aman.');
        }
        $baru = '';
        try {
            // Act
            [, $body] = $this->upload($this->png(), 'sejarah.png');
            $baru = $this->setting('gambar_sejarah');
            // Assert
            $this->assertStringContainsString('Pengaturan berhasil disimpan.', $body);
            $this->assertStringStartsWith('gambar_sejarah_', $baru);
        } finally {
            self::$db->exec("UPDATE konfigurasi SET nilai_setting = '' WHERE nama_setting = 'gambar_sejarah'");
            if ($baru !== '') {
                @unlink(dirname(__DIR__, 2) . '/assets/images/about/' . basename($baru));
            }
        }
    }
}
