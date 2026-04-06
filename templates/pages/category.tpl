{extends file='layouts/base.tpl'}

{block name="content"}
    {assign var=placeholder_1 value='/images/341c346274a5ed1dbf1976c8962150df.jpg'}
    {assign var=placeholder_2 value='/images/ba48bfa716f0f6721191f89562e9d07d.jpg'}
    {assign var=placeholder_3 value='/images/homepage.jpg'}

    <div class="page-head">
        <a class="back-link" href="/">Back to home</a>
        <h1 class="page-title">{$category.name|escape}</h1>
        {if $category.description ne ''}
            <p class="page-subtitle">{$category.description|escape}</p>
        {/if}
    </div>
    
    <div class="toolbar">
        <span class="toolbar__label">Sort</span>
        <a class="toolbar__link{if $sort eq 'published_at'} is-active{/if}" href="{$category_url|escape}?sort=published_at&direction={$date_direction|escape:'url'}&page=1">By date</a>
        <a class="toolbar__link{if $sort eq 'views_count'} is-active{/if}" href="{$category_url|escape}?sort=views_count&direction={$views_direction|escape:'url'}&page=1">By views</a>
    </div>

    {if $articles|@count > 0}
        <ul class="article-grid article-grid--compact">
            {foreach from=$articles item=article name=category_articles}
                <li class="article-card">
                    <a class="article-card__media" href="/article/{$article.slug|escape:'url'}" aria-label="Open {$article.title|escape}">
                        {assign var=placeholder_image value=$placeholder_1}
                        {if $smarty.foreach.category_articles.iteration is even}
                            {assign var=placeholder_image value=$placeholder_2}
                        {/if}
                        {if $smarty.foreach.category_articles.iteration is div by 3}
                            {assign var=placeholder_image value=$placeholder_3}
                        {/if}
                        <img src="{$placeholder_image|escape}" alt="{$article.title|escape}">
                    </a>
                    <h3 class="article-card__title">
                        <a href="/article/{$article.slug|escape:'url'}">{$article.title|escape}</a>
                    </h3>
                    <p class="article-card__meta">{$article.published_at|escape} • {$article.views_count|escape} views</p>
                    <p class="article-card__excerpt">
                        {if $article.description ne ''}
                            {$article.description|escape}
                        {else}
                            Read article for details.
                        {/if}
                    </p>
                    <a class="article-card__more" href="/article/{$article.slug|escape:'url'}">Continue Reading</a>
                </li>
            {/foreach}
        </ul>
    {else}
        <p>No articles found in this category.</p>
    {/if}

    {if $total_pages > 1}
        <nav class="pager" aria-label="Pagination">
            {if $current_page > 1}
                <a class="pager__item pager__item--control" href="{$category_url|escape}?sort={$sort|escape:'url'}&direction={$direction|escape:'url'}&page={$current_page-1}">Previous</a>
            {/if}

            {section name=page loop=$total_pages+1 start=1 step=1}
                {assign var=page_number value=$smarty.section.page.index}
                {if $page_number == $current_page}
                    <strong class="pager__item is-active">{$page_number}</strong>
                {else}
                    <a class="pager__item" href="{$category_url|escape}?sort={$sort|escape:'url'}&direction={$direction|escape:'url'}&page={$page_number}">{$page_number}</a>
                {/if}
            {/section}

            {if $current_page < $total_pages}
                <a class="pager__item pager__item--control" href="{$category_url|escape}?sort={$sort|escape:'url'}&direction={$direction|escape:'url'}&page={$current_page+1}">Next</a>
            {/if}
        </nav>
    {/if}
{/block}
