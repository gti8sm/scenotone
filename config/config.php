<?php

declare(strict_types=1);

return [
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'scenotone',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'site_title' => 'Scènotone',
    ],
    'llm' => [
        'provider' => 'openai',
        'api_key' => '',
        'model' => 'gpt-4o-mini',
        'endpoint' => 'https://api.openai.com/v1/chat/completions',
        'timeout_seconds' => 60,
    ],
    'maintenance' => [
        'migration_token' => '',
    ],
];
