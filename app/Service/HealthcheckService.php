<?php

declare(strict_types=1);

namespace App\Service;

use App\Infrastructure\Database\DatabaseConnection;
use Smarty;
use Throwable;

final class HealthcheckService
{
    public function checkTemplateEngine(Smarty $smarty): array
    {
        try {
            $output = $smarty->fetch('pages/home.tpl');

            return [
                'ok' => $output !== '',
                'message' => $output !== '' ? 'Template rendering succeeded' : 'Template rendered empty output',
            ];
        } catch (Throwable $exception) {
            return [
                'ok' => false,
                'message' => 'Template check failed: ' . $exception->getMessage(),
            ];
        }
    }

    public function checkDatabaseConnection(DatabaseConnection $connection): array
    {
        try {
            $connection->getPdo()->query('SELECT 1');

            return [
                'ok' => true,
                'message' => 'Database connection succeeded',
            ];
        } catch (Throwable $exception) {
            return [
                'ok' => false,
                'message' => 'Database check failed: ' . $exception->getMessage(),
            ];
        }
    }
}
