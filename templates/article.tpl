{extends file="layout.tpl"}

{block name="title"}{$article->title}{/block}

{block name="content"}
    <article class="article">
        <h1 class="page-title">{$article->title}</h1>
        <p class="article__meta">
            <time datetime="{$article->publishedAt->format('Y-m-d')}">{$article->publishedAt->format('d.m.Y')}</time>
            · Просмотров: {$article->views}
        </p>
        {if $categories}
            <p class="article__categories">
                {foreach $categories as $category}
                    <a class="link" href="/category/{$category->id}">{$category->name}</a>{if !$category@last}, {/if}
                {/foreach}
            </p>
        {/if}
        <img class="article__image" src="/images/{$article->image}" alt="" width="640" height="400">
        <p class="article__description">{$article->description}</p>
        {* nofilter сохраняет теги <br>, но отключает автоэкранирование, поэтому нужен именно escape:'force':
           обычный escape Smarty пропускает, когда автоэкранирование включено *}
        <div class="article__content">{$article->content|escape:'force'|nl2br nofilter}</div>
    </article>

    {if $similarArticles}
        <section class="section">
            <h2 class="section__title">Похожие статьи</h2>
            <div class="cards">
                {foreach $similarArticles as $similar}
                    {include file="partials/article-card.tpl" article=$similar}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
