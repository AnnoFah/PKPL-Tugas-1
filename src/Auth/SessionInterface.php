<?php
namespace App\Auth;

interface SessionInterface {
    public function set(string $key, $value): void;
    public function get(string $key, $default = null);
    public function has(string $key): bool;
    public function remove(string $key): void;
    public function regenerateId(bool $deleteOldSession = true): bool;
    public function destroy(): void;
    public function all(): array;
}
