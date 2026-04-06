<?php

declare(strict_types=1);

namespace App\Repository\Contracts;

interface ArticleRepositoryInterface
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function findByCategory(int $categoryId, string $sort, string $direction, int $limit, int $offset): array;

    public function countByCategory(int $categoryId): int;

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findRelated(int $articleId, int $limit): array;

    public function incrementViews(int $articleId): void;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findCategoriesByArticleId(int $articleId): array;
}
