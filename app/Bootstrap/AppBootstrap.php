<?php

declare(strict_types=1);

namespace App\Bootstrap;

use App\Controller\CategoryController;
use App\Controller\HomeController;
use App\Controller\ArticleController;
use App\Infrastructure\Database\ConnectionFactory;
use App\Infrastructure\Database\DatabaseConnection;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use App\Infrastructure\View\SmartyFactory;
use App\Service\ContentQueryService;
use App\Service\HealthcheckService;
use RuntimeException;
use Smarty;

final class AppBootstrap
{
    public function __construct(
        private readonly array $appConfig,
        private readonly array $routes,
        private readonly array $databaseConfig,
    ) {
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }

    public function getTemplatePathForRoute(string $path): string
    {
        if (!isset($this->routes[$path]['template'])) {
            throw new RuntimeException(sprintf('No template configured for route "%s"', $path));
        }

        return (string) $this->routes[$path]['template'];
    }

    public function getAppConfig(): array
    {
        return $this->appConfig;
    }

    public function createSmarty(): Smarty
    {
        return (new SmartyFactory($this->appConfig))->create();
    }

    public function createDatabaseConnection(): DatabaseConnection
    {
        $pdo = (new ConnectionFactory($this->databaseConfig))->create();

        return new DatabaseConnection($pdo);
    }

    public function createContentQueryService(): ContentQueryService
    {
        $databaseConnection = $this->createDatabaseConnection();
        $categoryRepository = new CategoryRepository($databaseConnection);
        $articleRepository = new ArticleRepository($databaseConnection);

        return new ContentQueryService($categoryRepository, $articleRepository);
    }

    public function createHomeController(): HomeController
    {
        return new HomeController(
            $this->createSmarty(),
            $this->createContentQueryService()
        );
    }

    public function createCategoryController(): CategoryController
    {
        return new CategoryController(
            $this->createSmarty(),
            $this->createContentQueryService()
        );
    }

    public function createArticleController(): ArticleController
    {
        return new ArticleController(
            $this->createSmarty(),
            $this->createContentQueryService()
        );
    }

    public function createHealthcheckService(): HealthcheckService
    {
        return new HealthcheckService();
    }
}
