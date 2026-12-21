<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Database\Repositories\ArticleRepository;
use App\Database\Repositories\CategoryRepository;
use App\Database\Repositories\Enums\ArticleSort;
use Core\Http\Exceptions\NotFoundException;

final class CategoryController
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
    ) {
    }

    public function show(int $id): string
    {
        $category = $this->categories->fetchById($id)
            ?? throw new NotFoundException("Категория не найдена: $id");

        $sort = ArticleSort::tryFrom((string) filter_input(INPUT_GET, 'sort')) ?? ArticleSort::Date;
        $articles = $this->articles->fetchByCategory($id, $sort, 10, 0);
        var_dump($category, $sort, $articles);
        die();

    }
}
