<?php

declare(strict_types=1);

namespace App\Http\Controller;

final class ArticleController
{
    public function __construct(
    ) {
    }

    public function show(int $id): string
    {
        return 'ArticleController: show method';
    }
}
