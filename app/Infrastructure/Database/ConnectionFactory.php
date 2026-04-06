<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use PDO;

final class ConnectionFactory
{
    public function __construct(private readonly array $databaseConfig)
    {
    }

    public function create(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            (string) $this->databaseConfig['host'],
            (int) $this->databaseConfig['port'],
            (string) $this->databaseConfig['database'],
            (string) $this->databaseConfig['charset']
        );

        $options = array_replace(
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ],
            (array) ($this->databaseConfig['options'] ?? [])
        );

        return new PDO(
            $dsn,
            (string) $this->databaseConfig['username'],
            (string) $this->databaseConfig['password'],
            $options
        );
    }
}
