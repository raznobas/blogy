{extends file='layouts/base.tpl'}

{block name="content"}
    {assign var=placeholder_1 value='/images/341c346274a5ed1dbf1976c8962150df.jpg'}
    {assign var=placeholder_2 value='/images/ba48bfa716f0f6721191f89562e9d07d.jpg'}
    {assign var=placeholder_3 value='/images/homepage.jpg'}

    <h1 class="visually-hidden">Blog Platform</h1>

    {if $category_blocks|@count > 0}
        {foreach from=$category_blocks item=block}
            <section class="category-block section">
                <div class="section__head">
                    <h2 class="section__title">{$block.category.name|escape}</h2>
                    <a class="section__link" href="/category/{$block.category.slug|escape:'url'}">View All</a>
                </div>

                <ul class="article-grid">
                    {foreach from=$block.articles item=article name=home_articles}
                        <li class="article-card">
                            <a class="article-card__media" href="/article/{$article.slug|escape:'url'}" aria-label="Open {$article.title|escape}">
                                {assign var=placeholder_image value=$placeholder_1}
                                {if $smarty.foreach.home_articles.iteration is even}
                                    {assign var=placeholder_image value=$placeholder_2}
                                {/if}
                                {if $smarty.foreach.home_articles.iteration is div by 3}
                                    {assign var=placeholder_image value=$placeholder_3}
                                {/if}
                                <img src="{$placeholder_image|escape}" alt="{$article.title|escape}">
                            </a>
                            <h3 class="article-card__title">
                                <a href="/article/{$article.slug|escape:'url'}">{$article.title|escape}</a>
                            </h3>
                            <p class="article-card__meta">{$article.published_at|escape}</p>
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
            </section>
        {/foreach}
    {else}
        <p>No published articles yet.</p>
    {/if}
{/block}
