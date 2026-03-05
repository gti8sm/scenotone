<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Database;
use App\Core\Migrations;

final class MigrationController
{
    public function run(): void
    {
        $token = (string)($_GET['token'] ?? '');
        $expected = (string)App::config('maintenance.migration_token', '');

        if ($expected === '' || !hash_equals($expected, $token)) {
            http_response_code(403);
            echo '403';
            return;
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();
        $migrationsDir = dirname(__DIR__, 2) . '/database/migrations';

        try {
            $ran = Migrations::run($pdo, $migrationsDir);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'ran' => $ran], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
    }
}
