<?php

declare(strict_types=1);

namespace App\Repository;

use App\Infrastructure\Database\DatabaseConnection;
use App\Repository\Contracts\CategoryRepositoryInterface;

final class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private readonly DatabaseConnection $databaseConnection)
    {
    }

    public function findAllWithArticlesCount(): array
    {
        $sql = <<<SQL
SELECT c.id, c.slug, c.name, c.description, COUNT(ac.article_id) AS articles_count
FROM categories c
LEFT JOIN article_category ac ON ac.category_id = c.id
GROUP BY c.id, c.slug, c.name, c.description
ORDER BY c.name ASC
SQL;

        return $this->databaseConnection->getPdo()->query($sql)->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->databaseConnection->getPdo()->prepare(
            'SELECT id, slug, name, description FROM categories WHERE slug = :slug LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);
        $category = $statement->fetch();

        return $category === false ? null : $category;
    }

    public function findWithLatestArticles(int $limitPerCategory): array
    {
        $statement = $this->databaseConnection->getPdo()->prepare(
            'SELECT c.id AS category_id, c.slug AS category_slug, c.name AS category_name, c.description AS category_description,
                    a.id AS article_id, a.slug AS article_slug, a.title AS article_title, a.description AS article_description,
                    a.image_path, a.published_at, a.views_count
             FROM categories c
             INNER JOIN article_category ac ON ac.category_id = c.id
             INNER JOIN articles a ON a.id = ac.article_id
             WHERE (
                SELECT COUNT(*)
                FROM article_category ac2
                INNER JOIN articles a2 ON a2.id = ac2.article_id
                WHERE ac2.category_id = c.id AND a2.published_at >= a.published_at
             ) <= :limitPerCategory
             ORDER BY c.name ASC, a.published_at DESC'
        );
        $statement->bindValue(':limitPerCategory', $limitPerCategory, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}