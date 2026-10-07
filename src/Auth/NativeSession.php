<?php
namespace App\Auth;

class NativeSession implements SessionInterface {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set(string $key, $value): void {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public function has(string $key): bool {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void {
        unset($_SESSION[$key]);
    }

    public function regenerateId(bool $deleteOldSession = true): bool {
        return session_regenerate_id($deleteOldSession);
    }

    public function destroy(): void {
        $_SESSION = [];
        if (session_id() !== '') {
            session_destroy();
        }
    }

    public function all(): array {
        return $_SESSION ?? [];
    }
}
