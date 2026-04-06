<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ContentQueryService;
use Smarty;

final class CategoryController
{
    private const ALLOWED_SORTS = ['published_at', 'views_count'];
    private const ALLOWED_DIRECTIONS = ['desc', 'asc'];
    private const PER_PAGE = 6;

    public function __construct(
        private readonly Smarty $smarty,
        private readonly ContentQueryService $contentQueryService
    ) {
    }

    public function show(string $slug): void
    {
        $category = $this->contentQueryService->getCategoryBySlug($slug);
        if ($category === null) {
            $this->renderNotFound();

            return;
        }

        $sort = $this->normalizeSort($_GET['sort'] ?? null);
        $direction = $this->normalizeDirection($_GET['direction'] ?? null);
        $page = $this->normalizePage($_GET['page'] ?? null);
        $offset = ($page - 1) * self::PER_PAGE;

        $listing = $this->contentQueryService->getCategoryListing((int) $category['id'], $sort, $direction, self::PER_PAGE, $offset);
        $total = (int) ($listing['total'] ?? 0);
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));

        if ($page > $totalPages) {
            $page = $totalPages;
            $offset = ($page - 1) * self::PER_PAGE;
            $listing = $this->contentQueryService->getCategoryListing((int) $category['id'], $sort, $direction, self::PER_PAGE, $offset);
        }

        $dateDirection = $sort === 'published_at' && $direction === 'desc' ? 'asc' : 'desc';
        $viewsDirection = $sort === 'views_count' && $direction === 'desc' ? 'asc' : 'desc';

        $this->smarty->assign('page_title', sprintf('Category: %s', (string) $category['name']));
        $this->smarty->assign('category', $category);
        $this->smarty->assign('articles', $listing['items']);
        $this->smarty->assign('sort', $sort);
        $this->smarty->assign('direction', $direction);
        $this->smarty->assign('date_direction', $dateDirection);
        $this->smarty->assign('views_direction', $viewsDirection);
        $this->smarty->assign('current_page', $page);
        $this->smarty->assign('total_pages', $totalPages);
        $this->smarty->assign('category_url', '/category/' . rawurlencode($slug));
        $this->smarty->display('pages/category.tpl');
    }

    private function normalizeSort(mixed $sort): string
    {
        if (!is_string($sort)) {
            return 'published_at';
        }

        return in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'published_at';
    }

    private function normalizeDirection(mixed $direction): string
    {
        if (!is_string($direction)) {
            return 'desc';
        }

        $normalized = strtolower($direction);

        return in_array($normalized, self::ALLOWED_DIRECTIONS, true) ? $normalized : 'desc';
    }

    private function normalizePage(mixed $page): int
    {
        if (is_int($page)) {
            return max(1, $page);
        }

        if (!is_string($page)) {
            return 1;
        }

        $normalized = (int) $page;

        return max(1, $normalized);
    }

    private function renderNotFound(): void
    {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo '404 Not Found';
    }
}
