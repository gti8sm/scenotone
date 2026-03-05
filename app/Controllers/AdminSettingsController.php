<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Settings;

final class AdminSettingsController extends Controller
{
    public function index(): void
    {
        if (!Auth::check() || !Auth::isAdmin()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();
        $engine = Settings::get($pdo, 'script_parser_engine', 'stub');

        $this->view('admin/settings', [
            'title' => 'Paramètres',
            'baseUrl' => App::baseUrl(),
            'engine' => $engine,
        ]);
    }

    public function save(): void
    {
        if (!Auth::check() || !Auth::isAdmin()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $engine = (string)($_POST['script_parser_engine'] ?? 'stub');
        $allowed = ['stub', 'llm', 'textract'];
        if (!in_array($engine, $allowed, true)) {
            $engine = 'stub';
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();
        Settings::set($pdo, 'script_parser_engine', $engine);

        header('Location: ' . App::baseUrl('/admin/settings'));
    }
}
