<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/db_helpers.php';

$projectRoot = project_root_path();
$migrationsDir = $projectRoot . '/database/migrations';

if (!is_dir($migrationsDir)) {
    fwrite(STDERR, "Migrations directory not found: {$migrationsDir}" . PHP_EOL);
    exit(1);
}

try {
    $pdo = create_pdo_connection();
    $pdo->exec('CREATE TABLE IF NOT EXISTS schema_migrations (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, filename VARCHAR(255) NOT NULL UNIQUE, applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

    $existing = $pdo->query('SELECT filename FROM schema_migrations')->fetchAll(\PDO::FETCH_COLUMN);
    $appliedMap = array_fill_keys(array_map('strval', $existing), true);

    $migrationFiles = glob($migrationsDir . '/*.sql');
    if ($migrationFiles === false) {
        throw new RuntimeException('Unable to list migration files');
    }

    sort($migrationFiles, SORT_STRING);

    foreach ($migrationFiles as $migrationPath) {
        $filename = basename($migrationPath);

        if (isset($appliedMap[$filename])) {
            echo "SKIPPED {$filename}" . PHP_EOL;
            continue;
        }

        $sql = load_sql_file($migrationPath);

        try {
            $pdo->exec($sql);
            $statement = $pdo->prepare('INSERT INTO schema_migrations (filename) VALUES (:filename)');
            $statement->execute(['filename' => $filename]);
            echo "APPLIED {$filename}" . PHP_EOL;
        } catch (\Throwable $exception) {
            throw new RuntimeException(
                sprintf('Migration failed for %s: %s', $filename, $exception->getMessage()),
                0,
                $exception
            );
        }
    }

    exit(0);
} catch (\Throwable $exception) {
    fwrite(STDERR, 'ERROR: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
