<?php
namespace App\Auth;

class ArraySession implements SessionInterface {
    private array $data = [];
    private bool $regenerated = false;

    public function set(string $key, $value): void {
        $this->data[$key] = $value;
    }

    public function get(string $key, $default = null) {
        return $this->data[$key] ?? $default;
    }

    public function has(string $key): bool {
        return isset($this->data[$key]);
    }

    public function remove(string $key): void {
        unset($this->data[$key]);
    }

    public function regenerateId(bool $deleteOldSession = true): bool {
        $this->regenerated = true;
        return true;
    }

    public function isRegenerated(): bool {
        return $this->regenerated;
    }

    public function destroy(): void {
        $this->data = [];
    }

    public function all(): array {
        return $this->data;
    }
}
