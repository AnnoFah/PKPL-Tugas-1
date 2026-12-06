<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class UmkmValidatorTest extends TestCase {

    /**
     * @dataProvider bvaCases
     */
    public function testBvaCasesAcceptValidBoundaries(string $caseId, string $nama, string $kontak, int $size): void {
        $post = [
            'nama_usaha' => $nama,
            'kategori'   => 'kuliner',
            'kontak'     => $kontak,
            'email'      => 'info@rw07temas.id',
            'status'     => 'aktif'
        ];

        $file = [
            'name'     => 'test.png',
            'error'    => UPLOAD_ERR_OK,
            'size'     => $size,
            'tmp_name' => '' // validation bypasses finfo if empty tmp_name
        ];

        $result = validate_umkm_form($post, $file);

        $this->assertTrue($result['valid'], "$caseId harus diterima dan valid");
        $this->assertSame('', $result['error']);
    }

    public static function bvaCases(): array {
        return [
            'TC-BVA-01 (Min a)'     => ['TC-BVA-01', str_repeat('A', 1),   str_repeat('1', 12), 1000000],
            'TC-BVA-02 (Min+ a)'    => ['TC-BVA-02', str_repeat('A', 2),   str_repeat('1', 12), 1000000],
            'TC-BVA-03 (Max- a)'    => ['TC-BVA-03', str_repeat('A', 99),  str_repeat('1', 12), 1000000],
            'TC-BVA-04 (Max a)'     => ['TC-BVA-04', str_repeat('A', 100), str_repeat('1', 12), 1000000],
            'TC-BVA-05 (Min b)'     => ['TC-BVA-05', str_repeat('A', 50),  str_repeat('1', 1),  1000000],
            'TC-BVA-06 (Min+ b)'    => ['TC-BVA-06', str_repeat('A', 50),  str_repeat('1', 2),  1000000],
            'TC-BVA-07 (Max- b)'    => ['TC-BVA-07', str_repeat('A', 50),  str_repeat('1', 19), 1000000],
            'TC-BVA-08 (Max b)'     => ['TC-BVA-08', str_repeat('A', 50),  str_repeat('1', 20), 1000000],
            'TC-BVA-09 (Min c)'     => ['TC-BVA-09', str_repeat('A', 50),  str_repeat('1', 12), 100],
            'TC-BVA-10 (Min+ c)'    => ['TC-BVA-10', str_repeat('A', 50),  str_repeat('1', 12), 101],
            'TC-BVA-11 (Max- c)'    => ['TC-BVA-11', str_repeat('A', 50),  str_repeat('1', 12), 1999998],
            'TC-BVA-12 (Max c)'     => ['TC-BVA-12', str_repeat('A', 50),  str_repeat('1', 12), 1999999],
            'TC-BVA-13 (Nominal)'   => ['TC-BVA-13', str_repeat('A', 50),  str_repeat('1', 12), 1000000],
        ];
    }

    /**
     * @dataProvider epCases
     */
    public function testEpCasesWeakRobust(string $caseId, array $post, ?array $file, bool $expectedValid, string $expectedError): void {
        $result = validate_umkm_form($post, $file);

        $this->assertSame($expectedValid, $result['valid'], "$caseId valid status mismatch");
        $this->assertSame($expectedError, $result['error'], "$caseId error message mismatch");
    }

    public static function epCases(): array {
        $validBase = [
            'nama_usaha' => 'Warung Bu Siti',
            'kategori'   => 'kuliner',
            'kontak'     => '081234567890',
            'email'      => 'budi@contoh.com',
            'status'     => 'aktif'
        ];
        $validFile = [
            'name'     => 'foto.jpg',
            'error'    => UPLOAD_ERR_OK,
            'size'     => 500000,
            'tmp_name' => ''
        ];

        return [
            'TC-EP-01 (kuliner)' => [
                'TC-EP-01',
                array_merge($validBase, ['kategori' => 'kuliner']),
                $validFile,
                true,
                ''
            ],
            'TC-EP-02 (kerajinan)' => [
                'TC-EP-02',
                array_merge($validBase, ['kategori' => 'kerajinan']),
                $validFile,
                true,
                ''
            ],
            'TC-EP-03 (hiburan)' => [
                'TC-EP-03',
                array_merge($validBase, ['kategori' => 'hiburan']),
                $validFile,
                true,
                ''
            ],
            'TC-EP-04 (jasa)' => [
                'TC-EP-04',
                array_merge($validBase, ['kategori' => 'jasa']),
                $validFile,
                true,
                ''
            ],
            'TC-EP-05 (toko)' => [
                'TC-EP-05',
                array_merge($validBase, ['kategori' => 'toko']),
                $validFile,
                true,
                ''
            ],
            'TC-EP-06 (nama kosong)' => [
                'TC-EP-06',
                array_merge($validBase, ['nama_usaha' => '']),
                $validFile,
                false,
                'Nama Usaha dan Kategori wajib diisi.'
            ],
            'TC-EP-07 (nama 101 char)' => [
                'TC-EP-07',
                array_merge($validBase, ['nama_usaha' => str_repeat('A', 101)]),
                $validFile,
                false,
                'Nama Usaha maksimal 100 karakter.'
            ],
            'TC-EP-08 (kontak 21 digit)' => [
                'TC-EP-08',
                array_merge($validBase, ['kontak' => str_repeat('0', 21)]),
                $validFile,
                false,
                'Kontak maksimal 20 karakter.'
            ],
            'TC-EP-13 (kontak non-digit)' => [
                'TC-EP-13',
                array_merge($validBase, ['kontak' => '0812-abcd-efgh']),
                $validFile,
                false,
                'Nomor kontak hanya boleh berisi angka.'
            ],
            'TC-EP-09 (email budi@)' => [
                'TC-EP-09',
                array_merge($validBase, ['email' => 'budi@']),
                $validFile,
                false,
                'Format email tidak valid.'
            ],
            'TC-EP-10 (kategori otomotif)' => [
                'TC-EP-10',
                array_merge($validBase, ['kategori' => 'otomotif']),
                $validFile,
                false,
                'Kategori tidak valid.'
            ],
            'TC-EP-11 (gambar .gif)' => [
                'TC-EP-11',
                $validBase,
                ['name' => 'animasi.gif', 'error' => UPLOAD_ERR_OK, 'size' => 500000, 'tmp_name' => ''],
                false,
                'Tipe file tidak diizinkan. Hanya JPG, JPEG, dan PNG.'
            ],
            'TC-EP-12 (gambar 2.5MB)' => [
                'TC-EP-12',
                $validBase,
                ['name' => 'besar.jpg', 'error' => UPLOAD_ERR_OK, 'size' => 2500000, 'tmp_name' => ''],
                false,
                'Ukuran file terlalu besar. Maksimal 2MB.'
            ],
        ];
    }
}
