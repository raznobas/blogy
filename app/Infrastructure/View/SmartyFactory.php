<?php

declare(strict_types=1);

namespace App\Infrastructure\View;

use Smarty;

final class SmartyFactory
{
    public function __construct(private readonly array $appConfig)
    {
    }

    public function create(): Smarty
    {
        $smarty = new Smarty();
        $smarty->setTemplateDir((string) $this->appConfig['templates_dir']);
        $smarty->setCompileDir((string) $this->appConfig['compile_dir']);
        $smarty->setCacheDir((string) $this->appConfig['cache_dir']);
        $smarty->escape_html = true;

        return $smarty;
    }
}
