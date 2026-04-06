<?php

declare(strict_types=1);

use App\Bootstrap\AppBootstrap;
use Dotenv\Dotenv;


require __DIR__ . '/../vendor/autoload.php';

$projectRoot = dirname(__DIR__);

if (file_exists($projectRoot . '/.env')) {
    Dotenv::createImmutable($projectRoot)->safeLoad();
}

$appConfig = require $projectRoot . '/config/app.php';
$routes = require $projectRoot . '/config/routes.php';
$databaseConfig = require $projectRoot . '/config/database.php';

$bootstrap = new AppBootstrap($appConfig, $routes, $databaseConfig);
$healthcheckService = $bootstrap->createHealthcheckService();

$flags = array_slice($argv ?? [], 1);
$renderOnly = in_array('--render-test', $flags, true);
$dbOnly = in_array('--db-check', $flags, true);

$templateStatus = ['ok' => true, 'message' => 'Template check skipped'];
$databaseStatus = ['ok' => true, 'message' => 'Database check skipped'];

if (!$dbOnly) {
    $smarty = $bootstrap->createSmarty();
    $smarty->assign('page_title', 'Blog Platform');
    $smarty->assign('category_blocks', []);
    $templateStatus = $healthcheckService->checkTemplateEngine($smarty);
}

if (!$renderOnly) {
    try {
        $databaseConnection = $bootstrap->createDatabaseConnection();
        $databaseStatus = $healthcheckService->checkDatabaseConnection($databaseConnection);
    } catch (\Throwable $exception) {
        $databaseStatus = [
            'ok' => false,
            'message' => 'Database check failed: ' . $exception->getMessage(),
        ];
    }
}

echo sprintf("Template check: %s\n", $templateStatus['ok'] ? 'OK' : 'FAIL');
echo $templateStatus['message'] . PHP_EOL;
echo sprintf("Database check: %s\n", $databaseStatus['ok'] ? 'OK' : 'FAIL');
echo $databaseStatus['message'] . PHP_EOL;

if (!$templateStatus['ok'] || !$databaseStatus['ok']) {
    exit(1);
}

exit(0);
