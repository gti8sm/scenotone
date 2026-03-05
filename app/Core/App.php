<?php

declare(strict_types=1);

namespace App\Core;

final class App
{
    private static array $config = [];
    private static string $baseUrl = '';

    public static function setConfig(array $config): void
    {
        self::$config = $config;
    }

    public static function config(string $key, mixed $default = null): mixed
    {
        $segments = $key === '' ? [] : explode('.', $key);
        $value = self::$config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public static function setBaseUrl(string $baseUrl): void
    {
        self::$baseUrl = rtrim($baseUrl, '/');
    }

    public static function baseUrl(string $path = ''): string
    {
        $path = '/' . ltrim($path, '/');
        return self::$baseUrl . ($path === '/' ? '' : $path);
    }
}
