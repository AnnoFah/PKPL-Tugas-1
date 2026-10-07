<?php
namespace App\Auth;

interface LoginAttemptServiceInterface {
    public function isLockedOut(string $username, string $ip): bool;
    public function recordFailure(string $username, string $ip): void;
    public function resetAttempts(string $username, string $ip): void;
}
