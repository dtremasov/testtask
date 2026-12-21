<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Database\Repositories\ArticleRepository;
use App\Database\Repositories\CategoryRepository;
use App\Database\Repositories\Enums\ArticleSort;
use Core\Http\Exceptions\NotFoundException;
use Core\Paginator;
use Core\View\View;

final class CategoryController
{
    private const ARTICLES_PER_PAGE = 6;

    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
        private readonly View $view,
    ) {
    }

    public function show(int $id): string
    {
        $category = $this->categories->fetchById($id)
            ?? throw new NotFoundException("Категория не найдена: $id");

        $sort = ArticleSort::tryFrom((string) filter_input(INPUT_GET, 'sort')) ?? ArticleSort::Date;

        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $paginator = new Paginator($this->articles->countByCategory($id), self::ARTICLES_PER_PAGE, $page);

        if (!$paginator->pageExists()) {
            throw new NotFoundException("Страница списка не найдена: $page");
        }

        $articles = $this->articles->fetchByCategory($id, $sort, $paginator->perPage, $paginator->offset());

        return $this->view->render('category.tpl', [
            'category' => $category,
            'articles' => $articles,
            'sort' => $sort->value,
            'paginator' => $paginator,
        ]);

    }
}
