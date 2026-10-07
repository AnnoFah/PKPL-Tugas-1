<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class RegisterValidatorTest extends TestCase {

    public function testValidRegistrationWithoutOptionalEmail(): void {
        // TC-FN-09: Data uji admin02 / Admin Dua / Admin1234 / konfirmasi sama
        $post = [
            'username'            => 'admin02',
            'nama_lengkap'        => 'Admin Dua',
            'password'            => 'Admin1234',
            'konfirmasi_password' => 'Admin1234',
            'email'               => ''
        ];

        $result = validate_register_input($post);

        $this->assertTrue($result['valid']);
        $this->assertSame('', $result['error']);
        $this->assertSame('admin02', $result['data']['username']);
        $this->assertNull($result['data']['email']);
    }

    public function testValidRegistrationWithEmail(): void {
        $post = [
            'username'            => 'admin03',
            'nama_lengkap'        => 'Admin Tiga',
            'password'            => 'Admin1234',
            'konfirmasi_password' => 'Admin1234',
            'email'               => 'admin03@rw07temas.id'
        ];

        $result = validate_register_input($post);

        $this->assertTrue($result['valid']);
        $this->assertSame('admin03@rw07temas.id', $result['data']['email']);
    }

    public function testUsernameNormalizedToLowercase(): void {
        $post = [
            'username'            => 'ADMIN04',
            'nama_lengkap'        => 'Admin Empat',
            'password'            => 'Admin1234',
            'konfirmasi_password' => 'Admin1234',
            'email'               => ''
        ];

        $result = validate_register_input($post);

        $this->assertTrue($result['valid']);
        $this->assertSame('admin04', $result['data']['username']);
    }

    public function testRejectShortPassword(): void {
        // TC-FN-10 / TCON-10: Password kurang dari 8 karakter
        $post = [
            'username'            => 'admin05',
            'nama_lengkap'        => 'Admin Lima',
            'password'            => 'Admin12',
            'konfirmasi_password' => 'Admin12',
            'email'               => ''
        ];

        $result = validate_register_input($post);

        $this->assertFalse($result['valid']);
        $this->assertSame('Password minimal 8 karakter.', $result['error']);
    }

    public function testRejectPasswordMismatch(): void {
        // TC-FN-11 / TCON-11: Konfirmasi password tidak cocok
        $post = [
            'username'            => 'admin06',
            'nama_lengkap'        => 'Admin Enam',
            'password'            => 'Admin1234',
            'konfirmasi_password' => 'Admin12345',
            'email'               => ''
        ];

        $result = validate_register_input($post);

        $this->assertFalse($result['valid']);
        $this->assertSame('Konfirmasi password tidak cocok.', $result['error']);
    }

    public function testRejectInvalidEmailFormat(): void {
        // TC-FN-12 / TCON-12: Format email tidak valid
        $post = [
            'username'            => 'admin07',
            'nama_lengkap'        => 'Admin Tujuh',
            'password'            => 'Admin1234',
            'konfirmasi_password' => 'Admin1234',
            'email'               => 'admin-bukan-email'
        ];

        $result = validate_register_input($post);

        $this->assertFalse($result['valid']);
        $this->assertSame('Format email tidak valid.', $result['error']);
    }

    public function testRejectShortUsername(): void {
        $post = [
            'username'            => 'adm',
            'nama_lengkap'        => 'Admin Pendek',
            'password'            => 'Admin1234',
            'konfirmasi_password' => 'Admin1234',
            'email'               => ''
        ];

        $result = validate_register_input($post);

        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('Username harus 4-50 karakter', $result['error']);
    }
}
