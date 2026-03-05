<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = dirname(__DIR__) . '/Views/' . ltrim($view, '/') . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            echo '500';
            return;
        }

        require $viewFile;
    }
}
