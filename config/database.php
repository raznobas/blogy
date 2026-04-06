<?php

declare(strict_types=1);

if (!function_exists('env_value')) {
    /**
     * @param mixed $default
     */
    function env_value(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }

        if (array_key_exists($key, $_SERVER) && $_SERVER[$key] !== '') {
            return $_SERVER[$key];
        }

        $value = getenv($key);

        if ($value !== false && $value !== '') {
            return $value;
        }

        return $default;
    }
}

return [
    'driver' => 'mysql',
    'host' => (string) env_value('DB_HOST', '127.0.0.1'),
    'port' => (int) env_value('DB_PORT', 3306),
    'database' => (string) env_value('DB_DATABASE', 'blog'),
    'username' => (string) env_value('DB_USERNAME', 'root'),
    'password' => (string) env_value('DB_PASSWORD', ''),
    'charset' => (string) env_value('DB_CHARSET', 'utf8mb4'),
    'collation' => (string) env_value('DB_COLLATION', 'utf8mb4_unicode_ci'),
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
];
