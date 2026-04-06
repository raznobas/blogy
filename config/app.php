<?php

declare(strict_types=1);

return [
    'app_env' => getenv('APP_ENV') ?: 'dev',
    'app_debug' => filter_var(getenv('APP_DEBUG') ?: '1', FILTER_VALIDATE_BOOL),
    'base_url' => getenv('APP_URL') ?: 'http://localhost',
    'templates_dir' => __DIR__ . '/../templates',
    'compile_dir' => __DIR__ . '/../var/compile',
    'cache_dir' => __DIR__ . '/../var/cache',
];
