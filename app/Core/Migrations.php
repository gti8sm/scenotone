<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

final class Migrations
{
    public static function ensureMigrationsTable(PDO $pdo): void
    {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS migrations (\n"
            . "  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,\n"
            . "  name VARCHAR(255) NOT NULL,\n"
            . "  applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,\n"
            . "  PRIMARY KEY (id),\n"
            . "  UNIQUE KEY uq_migrations_name (name)\n"
            . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
        );
    }

    public static function run(PDO $pdo, string $migrationsDir): array
    {
        self::ensureMigrationsTable($pdo);

        $applied = $pdo->query('SELECT name FROM migrations')->fetchAll(PDO::FETCH_COLUMN) ?: [];
        $appliedSet = array_fill_keys($applied, true);

        $files = glob(rtrim($migrationsDir, '/\\') . DIRECTORY_SEPARATOR . '*.sql') ?: [];
        sort($files, SORT_STRING);

        $ran = [];

        foreach ($files as $file) {
            $name = basename($file);
            if (isset($appliedSet[$name])) {
                continue;
            }

            $sql = file_get_contents($file);
            if ($sql === false) {
                throw new \RuntimeException('Migration read failed: ' . $name);
            }

            $statements = self::splitSqlStatements($sql);

            $pdo->beginTransaction();
            try {
                foreach ($statements as $stmt) {
                    if ($stmt === '') {
                        continue;
                    }
                    $pdo->exec($stmt);
                }

                $insert = $pdo->prepare('INSERT INTO migrations (name) VALUES (:name)');
                $insert->execute(['name' => $name]);

                $pdo->commit();
            } catch (\Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }

            $ran[] = $name;
        }

        return $ran;
    }

    private static function splitSqlStatements(string $sql): array
    {
        $sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
        $sql = trim($sql);

        if ($sql === '') {
            return [];
        }

        $parts = preg_split('/;\s*\n/', $sql);
        if ($parts === false) {
            return [$sql];
        }

        $out = [];
        foreach ($parts as $part) {
            $part = trim($part);
            $part = rtrim($part, ';');
            $out[] = $part;
        }

        return $out;
    }
}
