<?php

declare(strict_types=1);

namespace App\Database\Repositories\Enums;

enum ArticleSort: string
{
    case Date = 'date';
    case Views = 'views';

    public function orderBy(): string
    {
        return match ($this) {
            self::Date => 'articles.published_at DESC, articles.id DESC',
            self::Views => 'articles.views DESC, articles.id DESC',
        };
    }
}
