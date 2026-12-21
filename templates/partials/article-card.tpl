<article class="card">
    <a href="/article/{$article->id}">
        <img class="card__image" src="/images/{$article->image}" alt="" width="640" height="400">
    </a>
    <div class="card__body">
        <h3 class="card__title"><a href="/article/{$article->id}">{$article->title}</a></h3>
        <p class="card__meta">
            <time datetime="{$article->publishedAt->format('Y-m-d')}">{$article->publishedAt->format('d.m.Y')}</time>
            · Просмотров: {$article->views}
        </p>
        <p class="card__description">{$article->description}</p>
        <a class="link" href="/article/{$article->id}">Читать далее</a>
    </div>
</article>
