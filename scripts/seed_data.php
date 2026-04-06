<?php

declare(strict_types=1);

/**
 * @return array<int, string>
 */
function seed_files(string $seedDirectory): array
{
    $files = glob($seedDirectory . '/*.sql');
    if ($files === false) {
        throw new RuntimeException('Unable to list seed files');
    }

    sort($files, SORT_STRING);

    return $files;
}

function execute_seed_file(PDO $pdo, string $seedFile): void
{
    $sql = load_sql_file($seedFile);
    $pdo->exec($sql);
}

/**
 * @return array{categories:int,articles:int,article_category:int}
 */
function current_seed_counts(PDO $pdo): array
{
    $categories = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    $articles = (int) $pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn();
    $mapping = (int) $pdo->query('SELECT COUNT(*) FROM article_category')->fetchColumn();

    return [
        'categories' => $categories,
        'articles' => $articles,
        'article_category' => $mapping,
    ];
}
