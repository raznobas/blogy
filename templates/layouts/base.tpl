<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$page_title|default:'Blog Platform'}</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header">
    <div class="site-shell">
        <a class="site-logo" href="/">Blogy.</a>
    </div>
</header>

<main class="site-main">
    <div class="site-shell">
        {block name="content"}{/block}
    </div>
</main>

<footer class="site-footer">
    <div class="site-shell">
        <small>Copyright 2026. All Rights Reserved.</small>
    </div>
</footer>
</body>
</html>
