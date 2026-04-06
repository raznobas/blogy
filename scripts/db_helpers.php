<?php

declare(strict_types=1);

use App\Infrastructure\Database\ConnectionFactory;
use Dotenv\Dotenv;

if (!function_exists('project_root_path')) {
    function project_root_path(): string
    {
        return dirname(__DIR__);
    }
}

if (!function_exists('bootstrap_env')) {
    function bootstrap_env(): void
    {
        $projectRoot = project_root_path();
        $envFile = $projectRoot . '/.env';

        if (is_file($envFile)) {
            Dotenv::createImmutable($projectRoot)->safeLoad();
        }
    }
}

if (!function_exists('create_pdo_connection')) {
    function create_pdo_connection(): \PDO
    {
        bootstrap_env();

        /** @var array<string,mixed> $databaseConfig */
        $databaseConfig = require project_root_path() . '/config/database.php';

        return (new ConnectionFactory($databaseConfig))->create();
    }
}

if (!function_exists('load_sql_file')) {
    function load_sql_file(string $path): string
    {
        $sql = file_get_contents($path);

        if ($sql === false) {
            throw new RuntimeException(sprintf('Unable to read SQL file: %s', $path));
        }

        return $sql;
    }
}
