<?php
namespace App\Auth;

use PDO;

class PdoLoginAttemptService implements LoginAttemptServiceInterface {
    private PDO $db;
    private int $maxAttempts;
    private int $lockoutMinutes;

    public function __construct(PDO $db, int $maxAttempts = 5, int $lockoutMinutes = 15) {
        $this->db = $db;
        $this->maxAttempts = $maxAttempts;
        $this->lockoutMinutes = $lockoutMinutes;
    }

    public function isLockedOut(string $username, string $ip): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM login_attempts 
             WHERE ip_address = ? AND username = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)"
        );
        $stmt->execute([$ip, $username, $this->lockoutMinutes]);
        $count = (int)$stmt->fetchColumn();
        return $count >= $this->maxAttempts;
    }

    public function recordFailure(string $username, string $ip): void {
        $stmt = $this->db->prepare(
            "INSERT INTO login_attempts (ip_address, username, attempted_at) VALUES (?, ?, NOW())"
        );
        $stmt->execute([$ip, $username]);
    }

    public function resetAttempts(string $username, string $ip): void {
        $stmt = $this->db->prepare(
            "DELETE FROM login_attempts WHERE ip_address = ? AND username = ?"
        );
        $stmt->execute([$ip, $username]);
    }
}
