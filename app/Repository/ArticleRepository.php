<?php

declare(strict_types=1);

namespace App\Repository;

use App\Infrastructure\Database\DatabaseConnection;
use App\Repository\Contracts\ArticleRepositoryInterface;

final class ArticleRepository implements ArticleRepositoryInterface
{
    private const SORT_FIELDS = [
        'published_at' => 'a.published_at',
        'views_count' => 'a.views_count',
    ];
    private const SORT_DIRECTIONS = [
        'desc' => 'DESC',
        'asc' => 'ASC',
    ];

    public function __construct(private readonly DatabaseConnection $databaseConnection)
    {
    }

    public function findByCategory(int $categoryId, string $sort, string $direction, int $limit, int $offset): array
    {
        $sortField = self::SORT_FIELDS[$sort] ?? self::SORT_FIELDS['published_at'];
        $sortDirection = self::SORT_DIRECTIONS[$direction] ?? self::SORT_DIRECTIONS['desc'];

        $sql = <<<SQL
SELECT a.id, a.slug, a.title, a.description, a.content, a.image_path, a.published_at, a.views_count
FROM articles a
INNER JOIN article_category ac ON ac.article_id = a.id
WHERE ac.category_id = :categoryId
ORDER BY {$sortField} {$sortDirection}
LIMIT :limit OFFSET :offset
SQL;

        $statement = $this->databaseConnection->getPdo()->prepare($sql);
        $statement->bindValue(':categoryId', $categoryId, \PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function countByCategory(int $categoryId): int
    {
        $statement = $this->databaseConnection->getPdo()->prepare(
            'SELECT COUNT(*) FROM article_category WHERE category_id = :categoryId'
        );
        $statement->execute(['categoryId' => $categoryId]);

        return (int) $statement->fetchColumn();
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->databaseConnection->getPdo()->prepare(
            'SELECT id, slug, title, description, content, image_path, published_at, views_count
             FROM articles WHERE slug = :slug LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);
        $article = $statement->fetch();

        return $article === false ? null : $article;
    }

    public function findRelated(int $articleId, int $limit): array
    {
        $sql = <<<SQL
SELECT DISTINCT a.id, a.slug, a.title, a.description, a.image_path, a.published_at, a.views_count
FROM article_category pivot_source
INNER JOIN article_category pivot_related ON pivot_related.category_id = pivot_source.category_id
INNER JOIN articles a ON a.id = pivot_related.article_id
WHERE pivot_source.article_id = :articleId
  AND a.id <> :articleId
ORDER BY a.published_at DESC
LIMIT :limit
SQL;

        $statement = $this->databaseConnection->getPdo()->prepare($sql);
        $statement->bindValue(':articleId', $articleId, \PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function incrementViews(int $articleId): void
    {
        $statement = $this->databaseConnection->getPdo()->prepare(
            'UPDATE articles SET views_count = views_count + 1 WHERE id = :id'
        );
        $statement->bindValue(':id', $articleId, \PDO::PARAM_INT);
        $statement->execute();
    }

    public function findCategoriesByArticleId(int $articleId): array
    {
        $sql = <<<SQL
SELECT c.id, c.slug, c.name
FROM categories c
INNER JOIN article_category ac ON ac.category_id = c.id
WHERE ac.article_id = :articleId
ORDER BY c.name ASC
SQL;

        $statement = $this->databaseConnection->getPdo()->prepare($sql);
        $statement->bindValue(':articleId', $articleId, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
