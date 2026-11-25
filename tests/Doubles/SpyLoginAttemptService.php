<?php
namespace Tests\Doubles;

use App\Auth\LoginAttemptServiceInterface;

/**
 * Test Double: SPY.
 * Implementasi nyata yang sederhana + mencatat setiap pemanggilan (nama method,
 * username, IP) sehingga dapat diperiksa SETELAH Act selesai. Perilaku lockout
 * diatur lewat properti $locked (default: tidak terkunci).
 */
class SpyLoginAttemptService implements LoginAttemptServiceInterface {
    /** @var array<int, array{method:string, username:string, ip:string}> */
    public array $calls = [];
    public bool $locked = false;

    public function isLockedOut(string $username, string $ip): bool {
        $this->calls[] = ['method' => 'isLockedOut', 'username' => $username, 'ip' => $ip];
        return $this->locked;
    }

    public function recordFailure(string $username, string $ip): void {
        $this->calls[] = ['method' => 'recordFailure', 'username' => $username, 'ip' => $ip];
    }

    public function resetAttempts(string $username, string $ip): void {
        $this->calls[] = ['method' => 'resetAttempts', 'username' => $username, 'ip' => $ip];
    }

    /** Daftar nama method yang dipanggil, berurutan. */
    public function methodNames(): array {
        return array_column($this->calls, 'method');
    }

    public function countOf(string $method): int {
        return count(array_filter($this->calls, fn ($c) => $c['method'] === $method));
    }
}
