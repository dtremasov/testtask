<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Database\Repositories\ArticleRepository;
use App\Database\Repositories\CategoryRepository;
use Core\View\View;
use Smarty\Exception;

final class HomeController
{
    private const ARTICLES_PER_CATEGORY = 3;

    /**
     * @param CategoryRepository $categories
     * @param ArticleRepository $articles
     * @param View $view
     */
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
        private readonly View $view,
    ) {
    }

    /**
     * @return string
     * @throws Exception
     */
    public function index(): string
    {
        return $this->view->render('home.tpl', [
            'categories' => $this->categories->fetchNotEmpty(),
            'articlesByCategory' => $this->articles->fetchLatestByCategories(self::ARTICLES_PER_CATEGORY),
        ]);
    }
}
