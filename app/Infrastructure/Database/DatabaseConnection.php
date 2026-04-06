<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use PDO;

final class DatabaseConnection
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}
