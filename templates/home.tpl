{extends file="layout.tpl"}

{block name="title"}Главная{/block}

{block name="content"}
    {foreach $categories as $category}
        <section class="section">
            <div class="section__header">
                <h2 class="section__title">{$category->name}</h2>
                <a class="link" href="/category/{$category->id}">Все статьи</a>
            </div>
            <div class="cards">
                {foreach $articlesByCategory[$category->id] as $article}
                    {include file="partials/article-card.tpl" article=$article}
                {/foreach}
            </div>
        </section>
    {foreachelse}
        <p>Статей пока нет.</p>
    {/foreach}
{/block}
