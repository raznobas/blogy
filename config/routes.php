<?php

declare(strict_types=1);

return [
    '/' => [
        'controller' => 'HomeController',
        'action' => 'index',
        'template' => 'pages/home.tpl',
    ],
    '/category/{slug}' => [
        'pattern' => '#^/category/([a-z0-9-]+)$#',
        'controller' => 'CategoryController',
        'action' => 'show',
        'template' => 'pages/category.tpl',
    ],
    '/article/{slug}' => [
        'pattern' => '#^/article/([a-z0-9-]+)$#',
        'controller' => 'ArticleController',
        'action' => 'show',
        'template' => 'pages/article.tpl',
    ],
];
