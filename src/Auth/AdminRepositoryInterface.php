<?php
namespace App\Auth;

interface AdminRepositoryInterface {
    public function findByUsername(string $username): ?array;
}
