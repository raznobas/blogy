<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ContentQueryService;
use Smarty;

final class HomeController
{
    public function __construct(
        private readonly Smarty $smarty,
        private readonly ContentQueryService $contentQueryService
    ) {
    }

    public function index(): void
    {
        $rawBlocks = $this->contentQueryService->getHomeCategoryBlocks(3);
        $categoryBlocks = $this->groupCategoryBlocks($rawBlocks);

        $this->smarty->assign('page_title', 'Blog Platform');
        $this->smarty->assign('category_blocks', $categoryBlocks);
        $this->smarty->display('pages/home.tpl');
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array{category: array<string, mixed>, articles: array<int, array<string, mixed>>}>
     */
    private function groupCategoryBlocks(array $rows): array
    {
        $grouped = [];

        foreach ($rows as $row) {
            $categoryId = (int) ($row['category_id'] ?? 0);
            if ($categoryId <= 0) {
                continue;
            }

            if (!isset($grouped[$categoryId])) {
                $grouped[$categoryId] = [
                    'category' => [
                        'id' => $categoryId,
                        'slug' => (string) ($row['category_slug'] ?? ''),
                        'name' => (string) ($row['category_name'] ?? ''),
                        'description' => (string) ($row['category_description'] ?? ''),
                    ],
                    'articles' => [],
                ];
            }

            if (count($grouped[$categoryId]['articles']) >= 3) {
                continue;
            }

            $grouped[$categoryId]['articles'][] = [
                'id' => (int) ($row['article_id'] ?? 0),
                'slug' => (string) ($row['article_slug'] ?? ''),
                'title' => (string) ($row['article_title'] ?? ''),
                'description' => (string) ($row['article_description'] ?? ''),
                'image_path' => (string) ($row['image_path'] ?? ''),
                'published_at' => (string) ($row['published_at'] ?? ''),
                'views_count' => (int) ($row['views_count'] ?? 0),
            ];
        }

        return array_values($grouped);
    }
}
