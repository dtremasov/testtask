{extends file="layout.tpl"}

{block name="title"}{$category->name}{/block}

{block name="content"}
    <section class="section">
        <h1 class="page-title">{$category->name}</h1>
        <p class="page-description">{$category->description}</p>

        {if $articles}
            <nav class="sort" aria-label="Сортировка">
                Сортировать:
                <a class="sort__link{if $sort === 'date'} sort__link--active{/if}" href="/category/{$category->id}?sort=date">по дате</a>
                <a class="sort__link{if $sort === 'views'} sort__link--active{/if}" href="/category/{$category->id}?sort=views">по просмотрам</a>
            </nav>

            <div class="cards">
                {foreach $articles as $article}
                    {include file="partials/article-card.tpl" article=$article}
                {/foreach}
            </div>
        {else}
            <p>В этой категории пока нет статей.</p>
        {/if}

        {if $paginator->pagesCount > 1}
            <nav class="pagination" aria-label="Страницы">
                {for $number = 1 to $paginator->pagesCount}
                    {if $number === $paginator->page}
                        <span class="pagination__item pagination__item--active" aria-current="page">{$number}</span>
                    {else}
                        <a class="pagination__item" href="/category/{$category->id}?sort={$sort}&amp;page={$number}">{$number}</a>
                    {/if}
                {/for}
            </nav>
        {/if}
    </section>
{/block}
