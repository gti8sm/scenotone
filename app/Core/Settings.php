<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

final class Settings
{
    public static function get(PDO $pdo, string $key, ?string $default = null): ?string
    {
        $stmt = $pdo->prepare('SELECT value FROM settings WHERE `key` = :key LIMIT 1');
        $stmt->execute(['key' => $key]);
        $val = $stmt->fetchColumn();

        if ($val === false || $val === null) {
            return $default;
        }

        return (string)$val;
    }

    public static function set(PDO $pdo, string $key, string $value): void
    {
        $stmt = $pdo->prepare('INSERT INTO settings (`key`, `value`) VALUES (:key, :value) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)');
        $stmt->execute(['key' => $key, 'value' => $value]);
    }
}
