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
        'anthropic_version' => '2023-06-01',
        'timeout_seconds' => 60,
    ],
    'aws' => [
        'region' => 'eu-west-3',
        'access_key' => '',
        'secret_key' => '',
    ],
    'polly' => [
        'enabled' => false,
        'output_format' => 'mp3',
        'voice_default' => 'Lea',
    ],
    'maintenance' => [
        'migration_token' => '',
    ],
];
