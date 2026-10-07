<?php
namespace App\Auth;

class AuthService {
    private AdminRepositoryInterface $adminRepo;
    private SessionInterface $session;
    private ?LoginAttemptServiceInterface $loginAttemptService;

    public function __construct(
        AdminRepositoryInterface $adminRepo,
        SessionInterface $session,
        ?LoginAttemptServiceInterface $loginAttemptService = null
    ) {
        $this->adminRepo = $adminRepo;
        $this->session = $session;
        $this->loginAttemptService = $loginAttemptService;
    }

    /**
     * Memproses percobaan login admin (attempt).
     *
     * @param string $username
     * @param string $password
     * @param string $ip
     * @return bool
     */
    public function attempt(string $username, string $password, string $ip = '127.0.0.1'): bool {
        $username = trim($username);

        // Jika terdeteksi lockout oleh rate limiter, tolak langsung
        if ($this->loginAttemptService !== null && $this->loginAttemptService->isLockedOut($username, $ip)) {
            return false;
        }

        // Cari data admin di repositori
        $admin = $this->adminRepo->findByUsername($username);

        if ($admin !== null && isset($admin['password']) && password_verify($password, $admin['password'])) {
            // Berhasil login: reset percobaan gagal jika ada rate limiter
            if ($this->loginAttemptService !== null) {
                $this->loginAttemptService->resetAttempts($username, $ip);
            }

            // Regenerasi sesi dan simpan data user
            $this->session->regenerateId(true);
            $this->session->set('admin_id', $admin['id'] ?? null);
            $this->session->set('admin_username', $admin['username'] ?? $username);
            $this->session->set('admin_nama', $admin['nama_lengkap'] ?? '');

            return true;
        }

        // Gagal login: catat kegagalan jika ada rate limiter
        if ($this->loginAttemptService !== null) {
            $this->loginAttemptService->recordFailure($username, $ip);
        }

        return false;
    }

    /**
     * Memeriksa apakah username/IP saat ini sedang dibatasi (lockout).
     *
     * @param string $username
     * @param string $ip
     * @return bool
     */
    public function isLockedOut(string $username, string $ip = '127.0.0.1'): bool {
        if ($this->loginAttemptService !== null) {
            return $this->loginAttemptService->isLockedOut(trim($username), $ip);
        }
        return false;
    }
}
