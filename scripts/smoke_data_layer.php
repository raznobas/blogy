<?php

declare(strict_types=1);

use App\Infrastructure\Database\DatabaseConnection;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use App\Service\ContentQueryService;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/db_helpers.php';

function print_status(string $label, bool $ok, string $details): void
{
    echo sprintf('%s: %s', $label, $ok ? 'OK' : 'FAIL') . PHP_EOL;
    echo $details . PHP_EOL;
}

try {
    $pdo = create_pdo_connection();
    $databaseConnection = new DatabaseConnection($pdo);
    $categoryRepository = new CategoryRepository($databaseConnection);
    $articleRepository = new ArticleRepository($databaseConnection);
    $contentQueryService = new ContentQueryService($categoryRepository, $articleRepository);

    $categories = $categoryRepository->findAllWithArticlesCount();
    $checkCategories = is_array($categories);
    print_status('Categories count query', $checkCategories, $checkCategories ? 'Category query returned array' : 'Category query returned invalid result');

    $homeBlocks = $contentQueryService->getHomeCategoryBlocks(3);
    $checkHomeBlocks = is_array($homeBlocks);
    print_status('Home blocks query', $checkHomeBlocks, $checkHomeBlocks ? 'Home block query returned array' : 'Home block query returned invalid result');

    $related = $articleRepository->findRelated(1, 3);
    $checkRelated = is_array($related);
    print_status('Related articles query', $checkRelated, $checkRelated ? 'Related query returned array' : 'Related query returned invalid result');

    if (!$checkCategories || !$checkHomeBlocks || !$checkRelated) {
        exit(1);
    }

    exit(0);
} catch (Throwable $exception) {
    print_status('Repository smoke', false, 'Exception: ' . $exception->getMessage());
    exit(1);
}
