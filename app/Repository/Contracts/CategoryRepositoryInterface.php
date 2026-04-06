<?php

declare(strict_types=1);

namespace App\Repository\Contracts;

interface CategoryRepositoryInterface
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAllWithArticlesCount(): array;

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findWithLatestArticles(int $limitPerCategory): array;
}