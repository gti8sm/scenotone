<?php

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']);
    }

    public static function userId(): ?int
    {
        if (!self::check()) {
            return null;
        }

        $id = $_SESSION['user']['id'] ?? null;
        return is_numeric($id) ? (int)$id : null;
    }

    public static function isAdmin(): bool
    {
        if (!self::check()) {
            return false;
        }

        return (bool)($_SESSION['user']['is_admin'] ?? false);
    }

    public static function login(array $userRow): void
    {
        $_SESSION['user'] = [
            'id' => (int)($userRow['id'] ?? 0),
            'nom' => (string)($userRow['nom'] ?? ''),
            'email' => (string)($userRow['email'] ?? ''),
            'is_admin' => (bool)($userRow['is_admin'] ?? false),
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
    }
}
