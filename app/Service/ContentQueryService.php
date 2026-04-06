<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\Contracts\ArticleRepositoryInterface;
use App\Repository\Contracts\CategoryRepositoryInterface;

final class ContentQueryService
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly ArticleRepositoryInterface $articleRepository
    ) {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getHomeCategoryBlocks(int $limitPerCategory = 3): array
    {
        return $this->categoryRepository->findWithLatestArticles($limitPerCategory);
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public function getCategoryListing(int $categoryId, string $sort, string $direction, int $limit, int $offset): array
    {
        return [
            'items' => $this->articleRepository->findByCategory($categoryId, $sort, $direction, $limit, $offset),
            'total' => $this->articleRepository->countByCategory($categoryId),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCategoryBySlug(string $slug): ?array
    {
        return $this->categoryRepository->findBySlug($slug);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getArticleBySlug(string $slug): ?array
    {
        return $this->articleRepository->findBySlug($slug);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getRelatedArticles(int $articleId, int $limit = 3): array
    {
        return $this->articleRepository->findRelated($articleId, $limit);
    }

    public function incrementArticleViews(int $articleId): void
    {
        $this->articleRepository->incrementViews($articleId);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getArticleCategories(int $articleId): array
    {
        return $this->articleRepository->findCategoriesByArticleId($articleId);
    }
}
