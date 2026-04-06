{extends file='layouts/base.tpl'}

{block name="content"}
    {assign var=placeholder_1 value='/images/341c346274a5ed1dbf1976c8962150df.jpg'}
    {assign var=placeholder_2 value='/images/ba48bfa716f0f6721191f89562e9d07d.jpg'}
    {assign var=placeholder_3 value='/images/homepage.jpg'}

    <div class="page-head">
        <a class="back-link" href="/">Back to home</a>
    </div>

    <article class="article-page">
        <header class="article-page__head">
            <h1 class="article-page__title">{$article.title|escape}</h1>

            <p class="article-page__meta">
                {$article.published_at|escape} • {$article.views_count|escape} views
            </p>

            {if $categories|@count > 0}
                <p class="article-page__categories">
                    {foreach from=$categories item=category name=article_categories}
                        <a href="/category/{$category.slug|escape:'url'}">{$category.name|escape}</a>{if not $smarty.foreach.article_categories.last}, {/if}
                    {/foreach}
                </p>
            {/if}
        </header>

        <div class="article-page__media">
            <img src="{$placeholder_1|escape}" alt="{$article.title|escape}">
        </div>

        {if $article.description ne ''}
            <p class="article-page__description">{$article.description|escape}</p>
        {/if}

        <section class="article-page__content">
            <h2>Content</h2>
            <p>{$article.content|escape|nl2br}</p>
        </section>
    </article>

    <section class="related section">
        <div class="section__head">
            <h2 class="section__title">Related Articles</h2>
        </div>

        {if $related_articles|@count > 0}
            <ul class="article-grid article-grid--compact">
                {foreach from=$related_articles item=related name=related_articles_loop}
                    <li class="article-card">
                        <a class="article-card__media" href="/article/{$related.slug|escape:'url'}" aria-label="Open {$related.title|escape}">
                            {assign var=placeholder_image value=$placeholder_1}
                            {if $smarty.foreach.related_articles_loop.iteration is even}
                                {assign var=placeholder_image value=$placeholder_2}
                            {/if}
                            {if $smarty.foreach.related_articles_loop.iteration is div by 3}
                                {assign var=placeholder_image value=$placeholder_3}
                            {/if}
                            <img src="{$placeholder_image|escape}" alt="{$related.title|escape}">
                        </a>
                        <h3 class="article-card__title">
                            <a href="/article/{$related.slug|escape:'url'}">{$related.title|escape}</a>
                        </h3>
                        <p class="article-card__meta">{$related.published_at|escape} • {$related.views_count|escape} views</p>
                        <p class="article-card__excerpt">
                            {if $related.description ne ''}
                                {$related.description|escape}
                            {else}
                                Read article for details.
                            {/if}
                        </p>
                        <a class="article-card__more" href="/article/{$related.slug|escape:'url'}">Continue Reading</a>
                    </li>
                {/foreach}
            </ul>
        {else}
            <p>No related articles found.</p>
        {/if}
    </section>
{/block}
