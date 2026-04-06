<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ContentQueryService;
use Smarty;

final class ArticleController
{
    public function __construct(
        private readonly Smarty $smarty,
        private readonly ContentQueryService $contentQueryService
    ) {
    }

    public function show(string $slug): void
    {
        $article = $this->contentQueryService->getArticleBySlug($slug);
        if ($article === null) {
            $this->renderNotFound();

            return;
        }

        $articleId = (int) ($article['id'] ?? 0);
        if ($articleId <= 0) {
            $this->renderNotFound();

            return;
        }

        $this->contentQueryService->incrementArticleViews($articleId);
        $article['views_count'] = (int) ($article['views_count'] ?? 0) + 1;

        $categories = $this->contentQueryService->getArticleCategories($articleId);
        $relatedArticles = $this->contentQueryService->getRelatedArticles($articleId, 3);

        $this->smarty->assign('page_title', (string) ($article['title'] ?? 'Article'));
        $this->smarty->assign('article', $article);
        $this->smarty->assign('categories', $categories);
        $this->smarty->assign('related_articles', $relatedArticles);
        $this->smarty->assign('article_url', '/article/' . rawurlencode($slug));
        $this->smarty->display('pages/article.tpl');
    }

    private function renderNotFound(): void
    {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo '404 Not Found';
    }
}
