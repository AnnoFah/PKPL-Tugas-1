<?php
namespace Tests\Unit;

use App\Auth\AdminRepositoryInterface;
use App\Auth\ArraySession;
use App\Auth\AuthService;
use App\Auth\LoginAttemptServiceInterface;
use App\Auth\SessionInterface;
use PHPUnit\Framework\TestCase;
use Tests\Doubles\SpyLoginAttemptService;

/**
 * Lab Session Modul 4 (White-Box Testing & Unit Testing)
 * Unit under test : AuthService::attempt() dan AuthService::isLockedOut()
 * Fitur           : Login admin (FS-001; RQ-001 s.d. RQ-003; mitigasi R-07)
 *
 * Pemetaan ke Pre-Lab (Statement S1..S15 / Branch B1..B8):
 *   TC-01 -> testTc01LoginSuccessWithoutLimiter        (B2, B3, B6)
 *   TC-02 -> testTc02LoginSuccessWithLimiterResetsAttempts (B2, B3, B5)
 *   TC-03 -> testTc03LockedOutIsRejectedBeforeRepositoryLookup (B1)
 *   TC-04 -> testTc04WrongPasswordRecordsFailure       (B2, B4, B7)
 *   TC-05 -> testTc05UnknownUserWithoutLimiter         (B2, B4, B8)
 *   TC-06..TC-09 = test tambahan (sub-kondisi S5, trim, IP, nilai default)
 *
 * Test Double yang dipakai:
 *   Stub  : AdminRepositoryInterface (data admin tetap)
 *   Fake  : ArraySession (sesi in-memory yang berfungsi)
 *   Mock  : LoginAttemptServiceInterface / AdminRepositoryInterface (verifikasi interaksi)
 *   Spy   : SpyLoginAttemptService (mencatat panggilan, diperiksa setelah Act)
 *   Dummy : SessionInterface / LoginAttemptServiceInterface yang tidak dipakai pada jalur uji
 */
class AuthServiceAttemptTest extends TestCase {

    private const PASSWORD = 'rahasia123';

    /** Data admin valid dengan hash password sungguhan. */
    private function adminRow(array $override = []): array {
        return array_merge([
            'id'           => 1,
            'username'     => 'admin',
            'nama_lengkap' => 'Admin RW 07',
            'password'     => password_hash(self::PASSWORD, PASSWORD_BCRYPT, ['cost' => 4]),
        ], $override);
    }

    /** Stub repository: selalu mengembalikan $row (atau null). */
    private function repoStub(?array $row): AdminRepositoryInterface {
        $stub = $this->createStub(AdminRepositoryInterface::class);
        $stub->method('findByUsername')->willReturn($row);
        return $stub;
    }

    // ------------------------------------------------------------------
    // TC-01 | B2, B3, B6 | login sukses, tanpa limiter
    // ------------------------------------------------------------------
    public function testTc01LoginSuccessWithoutLimiter(): void {
        // Arrange
        $repo    = $this->repoStub($this->adminRow());   // Stub
        $session = new ArraySession();                    // Fake
        $service = new AuthService($repo, $session);      // limiter = null

        // Act
        $result = $service->attempt('admin', self::PASSWORD);

        // Assert
        $this->assertTrue($result);
        $this->assertSame(1, $session->get('admin_id'));
        $this->assertSame('admin', $session->get('admin_username'));
        $this->assertSame('Admin RW 07', $session->get('admin_nama'));
        $this->assertTrue($session->isRegenerated(), 'ID sesi harus diregenerasi (anti session fixation).');
    }

    // ------------------------------------------------------------------
    // TC-02 | B2, B3, B5 | login sukses, limiter ada dan tidak lockout
    // ------------------------------------------------------------------
    public function testTc02LoginSuccessWithLimiterResetsAttempts(): void {
        // Arrange
        $limiterMock = $this->createMock(LoginAttemptServiceInterface::class); // Mock
        $limiterMock->method('isLockedOut')->willReturn(false);
        $limiterMock->expects($this->once())
            ->method('resetAttempts')
            ->with('admin', '10.0.0.5');
        $limiterMock->expects($this->never())->method('recordFailure');

        $session = new ArraySession();
        $service = new AuthService($this->repoStub($this->adminRow()), $session, $limiterMock);

        // Act
        $result = $service->attempt('admin', self::PASSWORD, '10.0.0.5');

        // Assert (ekspektasi Mock diverifikasi otomatis oleh PHPUnit)
        $this->assertTrue($result);
        $this->assertTrue($session->has('admin_id'));
    }

    // ------------------------------------------------------------------
    // TC-03 | B1 | akun/IP terkunci -> ditolak sebelum menyentuh repository
    // ------------------------------------------------------------------
    public function testTc03LockedOutIsRejectedBeforeRepositoryLookup(): void {
        // Arrange
        $limiterStub = $this->createStub(LoginAttemptServiceInterface::class);
        $limiterStub->method('isLockedOut')->willReturn(true);

        $repoMock = $this->createMock(AdminRepositoryInterface::class);   // Mock
        $repoMock->expects($this->never())->method('findByUsername');

        $session = new ArraySession();
        $service = new AuthService($repoMock, $session, $limiterStub);

        // Act
        $result = $service->attempt('admin', self::PASSWORD);

        // Assert
        $this->assertFalse($result);
        $this->assertSame([], $session->all(), 'Sesi harus tetap kosong saat lockout.');
    }

    // ------------------------------------------------------------------
    // TC-04 | B2, B4, B7 | password salah, limiter ada
    // ------------------------------------------------------------------
    public function testTc04WrongPasswordRecordsFailure(): void {
        // Arrange
        $spy     = new SpyLoginAttemptService();           // Spy
        $session = new ArraySession();
        $service = new AuthService($this->repoStub($this->adminRow()), $session, $spy);

        // Act
        $result = $service->attempt('admin', 'salah', '192.168.1.9');

        // Assert
        $this->assertFalse($result);
        $this->assertSame([], $session->all());
        $this->assertSame(['isLockedOut', 'recordFailure'], $spy->methodNames());
        $this->assertSame(0, $spy->countOf('resetAttempts'));
        $this->assertSame('192.168.1.9', $spy->calls[1]['ip']);
    }

    // ------------------------------------------------------------------
    // TC-05 | B2, B4, B8 | username tidak ada, tanpa limiter
    // ------------------------------------------------------------------
    public function testTc05UnknownUserWithoutLimiter(): void {
        // Arrange
        $session = new ArraySession();
        $service = new AuthService($this->repoStub(null), $session);

        // Act
        $result = $service->attempt('tidakada', 'x');

        // Assert
        $this->assertFalse($result);
        $this->assertSame([], $session->all());
    }

    // ------------------------------------------------------------------
    // TC-06 | sub-kondisi S5 | admin ada tetapi field password tidak ada
    // ------------------------------------------------------------------
    public function testTc06AdminWithoutPasswordFieldIsRejected(): void {
        // Arrange
        $row = $this->adminRow();
        unset($row['password']);
        $session = new ArraySession();
        $service = new AuthService($this->repoStub($row), $session);

        // Act
        $result = $service->attempt('admin', self::PASSWORD);

        // Assert
        $this->assertFalse($result);
        $this->assertSame([], $session->all());
    }

    // ------------------------------------------------------------------
    // TC-07 | S1 | username di-trim sebelum dikirim ke repository
    // ------------------------------------------------------------------
    public function testTc07UsernameIsTrimmedBeforeLookup(): void {
        // Arrange
        $repoMock = $this->createMock(AdminRepositoryInterface::class);   // Mock
        $repoMock->expects($this->once())
            ->method('findByUsername')
            ->with('admin')
            ->willReturn($this->adminRow());
        $service = new AuthService($repoMock, new ArraySession());

        // Act
        $result = $service->attempt("  admin  ", self::PASSWORD);

        // Assert
        $this->assertTrue($result);
    }

    // ------------------------------------------------------------------
    // TC-08 | IP default dipakai bila parameter IP tidak diberikan
    // ------------------------------------------------------------------
    public function testTc08DefaultIpIsForwardedToLimiter(): void {
        // Arrange
        $spy     = new SpyLoginAttemptService();
        $service = new AuthService($this->repoStub(null), new ArraySession(), $spy);

        // Act
        $service->attempt('admin', 'x');

        // Assert
        $this->assertSame('127.0.0.1', $spy->calls[0]['ip']);
        $this->assertSame('127.0.0.1', $spy->calls[1]['ip']);
    }

    // ------------------------------------------------------------------
    // TC-09 | nilai default ketika kolom opsional admin tidak ada
    // ------------------------------------------------------------------
    public function testTc09MissingOptionalFieldsFallbackToDefaults(): void {
        // Arrange: hanya 'password' yang tersedia
        $row = ['password' => password_hash(self::PASSWORD, PASSWORD_BCRYPT, ['cost' => 4])];
        $session = new ArraySession();
        $service = new AuthService($this->repoStub($row), $session);

        // Act
        $result = $service->attempt('budi', self::PASSWORD);

        // Assert
        $this->assertTrue($result);
        $this->assertNull($session->get('admin_id'));
        $this->assertSame('budi', $session->get('admin_username'));
        $this->assertSame('', $session->get('admin_nama'));
    }

    // ------------------------------------------------------------------
    // AuthService::isLockedOut()
    // ------------------------------------------------------------------
    public function testIsLockedOutReturnsFalseWhenNoLimiter(): void {
        // Arrange: repo & session tidak dipakai pada jalur ini -> Dummy
        $dummyRepo    = $this->createStub(AdminRepositoryInterface::class);
        $dummySession = $this->createStub(SessionInterface::class);
        $service = new AuthService($dummyRepo, $dummySession);

        // Act
        $result = $service->isLockedOut('admin');

        // Assert
        $this->assertFalse($result);
    }

    public function testIsLockedOutDelegatesToLimiterWithTrimmedUsername(): void {
        // Arrange
        $dummyRepo    = $this->createStub(AdminRepositoryInterface::class);   // Dummy
        $dummySession = $this->createStub(SessionInterface::class);           // Dummy
        $spy = new SpyLoginAttemptService();
        $spy->locked = true;
        $service = new AuthService($dummyRepo, $dummySession, $spy);

        // Act
        $result = $service->isLockedOut('  admin ', '10.1.1.1');

        // Assert
        $this->assertTrue($result);
        $this->assertSame('admin', $spy->calls[0]['username']);
        $this->assertSame('10.1.1.1', $spy->calls[0]['ip']);
    }
}
