<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Database\Repositories\ArticleRepository;
use App\Database\Repositories\CategoryRepository;
use Core\Http\Exceptions\NotFoundException;
use Core\View\View;

final class ArticleController
{
    private const SIMILAR_COUNT = 3;

    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
        private readonly View $view,
    ) {
    }

    public function show(int $id): string
    {
        $this->articles->incrementViews($id);

        $article = $this->articles->fetchById($id)
            ?? throw new NotFoundException("Статья не найдена: $id");

        $categories = $this->categories->fetchByArticle($id);
        $similarArticles = $this->articles->fetchSimilar($id, self::SIMILAR_COUNT);

        return $this->view->render('article.tpl', [
            'article' => $article,
            'categories' => $categories,
            'similarArticles' => $similarArticles,
        ]);
    }
}
