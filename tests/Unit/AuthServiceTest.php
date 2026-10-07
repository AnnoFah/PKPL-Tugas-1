<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Auth\AuthService;
use App\Auth\AdminRepositoryInterface;
use App\Auth\ArraySession;

class AuthServiceTest extends TestCase {

    /**
     * UT-12: Login sukses (AuthService)
     * Test double: Stub repository + Fake session (ArraySession)
     */
    public function testUt12LoginSuccess(): void {
        // Arrange
        $adminData = [
            'id'           => 1,
            'username'     => 'admin',
            'nama_lengkap' => 'Admin RW 07',
            'password'     => password_hash('rahasia123', PASSWORD_DEFAULT)
        ];

        // Stub repository
        $repoStub = $this->createStub(AdminRepositoryInterface::class);
        $repoStub->method('findByUsername')->willReturn($adminData);

        // Fake session
        $fakeSession = new ArraySession();

        $authService = new AuthService($repoStub, $fakeSession);

        // Act
        $result = $authService->attempt('admin', 'rahasia123');

        // Assert
        $this->assertTrue($result);
        $this->assertEquals(1, $fakeSession->get('admin_id'));
        $this->assertEquals('admin', $fakeSession->get('admin_username'));
        $this->assertEquals('Admin RW 07', $fakeSession->get('admin_nama'));
        $this->assertTrue($fakeSession->isRegenerated());
    }

    /**
     * UT-13: Login gagal karena username tidak ditemukan
     * Test double: Stub repository
     */
    public function testUt13LoginFailedUsernameNotFound(): void {
        // Arrange: Stub mengembalikan null untuk username yang tidak ada
        $repoStub = $this->createStub(AdminRepositoryInterface::class);
        $repoStub->method('findByUsername')->willReturn(null);

        $fakeSession = new ArraySession();
        $authService = new AuthService($repoStub, $fakeSession);

        // Act
        $result = $authService->attempt('x', 'y');

        // Assert
        $this->assertFalse($result);
        $this->assertNull($fakeSession->get('admin_id'));
    }

    /**
     * UT-14: Login gagal karena password salah
     * Test double: Stub repository + Fake session (ArraySession)
     */
    public function testUt14LoginFailedWrongPassword(): void {
        // Arrange
        $adminData = [
            'id'           => 1,
            'username'     => 'admin',
            'nama_lengkap' => 'Admin RW 07',
            'password'     => password_hash('rahasia123', PASSWORD_DEFAULT)
        ];

        $repoStub = $this->createStub(AdminRepositoryInterface::class);
        $repoStub->method('findByUsername')->willReturn($adminData);

        $fakeSession = new ArraySession();
        $authService = new AuthService($repoStub, $fakeSession);

        // Act
        $result = $authService->attempt('admin', 'salah');

        // Assert
        $this->assertFalse($result);
        $this->assertNull($fakeSession->get('admin_id'));
        $this->assertEmpty($fakeSession->all());
    }

    /**
     * UT-15: Repo dipanggil sekali dengan parameter username yang tepat
     * Test double: Mock repository
     */
    public function testUt15RepoCalledOnceWithCorrectUsername(): void {
        // Arrange: Mock repository dengan ekspektasi findByUsername('admin') dipanggil tepat satu kali
        $repoMock = $this->createMock(AdminRepositoryInterface::class);
        $repoMock->expects($this->once())
            ->method('findByUsername')
            ->with('admin')
            ->willReturn(null);

        $fakeSession = new ArraySession();
        $authService = new AuthService($repoMock, $fakeSession);

        // Act
        $result = $authService->attempt('admin', 'x');

        // Assert
        $this->assertFalse($result);
    }
}
