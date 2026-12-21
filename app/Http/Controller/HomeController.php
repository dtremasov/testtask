<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Database\Repositories\ArticleRepository;
use App\Database\Repositories\CategoryRepository;

final class HomeController
{
    private const ARTICLES_PER_CATEGORY = 3;

    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
    ) {
    }

    public function index(): string
    {
        var_dump(
            $this->categories->fetchNotEmpty(),
            $this->articles->fetchLatestByCategories(self::ARTICLES_PER_CATEGORY),
        );
        die();
    }
}
