<?php

declare(strict_types=1);

use App\Bootstrap\AppBootstrap;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$projectRoot = dirname(__DIR__);
$envFile = $projectRoot . '/.env';

if (is_file($envFile)) {
    Dotenv::createImmutable($projectRoot)->safeLoad();
}

$appConfig = require __DIR__ . '/../config/app.php';
$routes = require __DIR__ . '/../config/routes.php';
$databaseConfig = require __DIR__ . '/../config/database.php';

$bootstrap = new AppBootstrap($appConfig, $routes, $databaseConfig);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) && $path !== '' ? $path : '/';

if ($path === '/' && isset($routes['/'])) {
    $route = $routes['/'];

    try {
        if (($route['controller'] ?? '') === 'HomeController' && ($route['action'] ?? '') === 'index') {
            $bootstrap->createHomeController()->index();
            exit;
        }
    } catch (\Throwable) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        echo '500 Internal Server Error';
        exit;
    }
}

if (isset($routes['/category/{slug}']['pattern'])) {
    $pattern = (string) $routes['/category/{slug}']['pattern'];
    $matches = [];

    if (preg_match($pattern, $path, $matches) === 1) {
        $slug = $matches[1] ?? '';

        try {
            $bootstrap->createCategoryController()->show((string) $slug);
            exit;
        } catch (\Throwable) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
            echo '500 Internal Server Error';
            exit;
        }
    }
}

if (isset($routes['/article/{slug}']['pattern'])) {
    $pattern = (string) $routes['/article/{slug}']['pattern'];
    $matches = [];

    if (preg_match($pattern, $path, $matches) === 1) {
        $slug = $matches[1] ?? '';

        try {
            $bootstrap->createArticleController()->show((string) $slug);
            exit;
        } catch (\Throwable) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
            echo '500 Internal Server Error';
            exit;
        }
    }
}

if (!isset($routes[$path])) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo '404 Not Found';
    exit;
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo '404 Not Found';
