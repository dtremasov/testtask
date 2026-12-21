<?php

declare(strict_types=1);

namespace App\Database\Repositories;

use App\Database\Repositories\Enums\ArticleSort;
use App\Entity\Article;
use DateTimeImmutable;
use PDO;

final class ArticleRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function fetchById(int $id): ?Article
    {
        $statement = $this->db->prepare('SELECT id, image, title, description, content, views, published_at FROM articles WHERE id = :id');
        $statement->execute(['id' => $id]);

        $row = $statement->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    /**
     * @return array<int, list<Article>> статьи, сгруппированные по id категории
     */
    public function fetchLatestByCategories(int $limit): array
    {
        $statement = $this->db->prepare(
            'SELECT category_id, id, image, title, description, views, published_at
             FROM (
                 SELECT 
                        article_category.category_id, 
                        articles.id, 
                        articles.image, 
                        articles.title, 
                        articles.description, 
                        articles.views, 
                        articles.published_at,
                        ROW_NUMBER() OVER (
                            PARTITION BY article_category.category_id
                            ORDER BY articles.published_at DESC, articles.id DESC
                        ) AS position
                 FROM articles
                 JOIN article_category ON article_category.article_id = articles.id
             ) ranked
             WHERE position <= :limit
             ORDER BY category_id, position'
        );
        $statement->execute(['limit' => $limit]);

        $articles = [];

        foreach ($statement as $row) {
            $articles[$row['category_id']][] = $this->hydrate($row);
        }

        return $articles;
    }

    /**
     * @return list<Article>
     */
    public function fetchByCategory(int $categoryId, ArticleSort $sort, int $limit, int $offset): array
    {
        $statement = $this->db->prepare(
            "SELECT articles.id, articles.image, articles.title, articles.description, articles.views, articles.published_at
             FROM articles
             JOIN article_category ON article_category.article_id = articles.id
             WHERE article_category.category_id = :category_id
             ORDER BY {$sort->orderBy()}
             LIMIT :limit OFFSET :offset"
        );
        $statement->execute(['category_id' => $categoryId, 'limit' => $limit, 'offset' => $offset]);

        return array_map($this->hydrate(...), $statement->fetchAll());
    }

    public function countByCategory(int $categoryId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM article_category WHERE category_id = :category_id');
        $statement->execute(['category_id' => $categoryId]);

        return (int) $statement->fetchColumn();
    }

    /**
     * @return list<Article>
     */
    public function fetchSimilar(int $articleId, int $limit): array
    {
        $statement = $this->db->prepare(
            'SELECT a.id, a.image, a.title, a.description, a.views, a.published_at
             FROM articles a
             LEFT JOIN article_category ac
                 ON ac.article_id = a.id
                 AND ac.category_id IN (SELECT category_id FROM article_category WHERE article_id = :article_id)
             WHERE a.id <> :current_id
             GROUP BY a.id
             ORDER BY COUNT(ac.category_id) DESC, a.published_at DESC, a.id DESC
             LIMIT :limit'
        );
        $statement->execute(['article_id' => $articleId, 'current_id' => $articleId, 'limit' => $limit]);

        return array_map($this->hydrate(...), $statement->fetchAll());
    }

    public function incrementViews(int $id): void
    {
        $statement = $this->db->prepare('UPDATE articles SET views = views + 1 WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    private function hydrate(array $row): Article
    {
        return new Article(
            id: $row['id'],
            image: $row['image'],
            title: $row['title'],
            description: $row['description'],
            views: $row['views'],
            publishedAt: new DateTimeImmutable($row['published_at']),
            content: $row['content'] ?? null,
        );
    }
}
