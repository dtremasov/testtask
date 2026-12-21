<?php

declare(strict_types=1);

namespace App\Database\Repositories;

use PDO;

final class CategoryRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function fetchById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, name, description FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function fetchAll(): array
    {
        return $this->db->query(
            'SELECT id, name, description
             FROM categories
             ORDER BY id'
        )->fetchAll();
    }

    public function fetchNotEmpty(): array
    {
        return $this->db->query(
            'SELECT id, name, description
             FROM categories
             WHERE EXISTS (SELECT 1 FROM article_category WHERE article_category.category_id = categories.id)
             ORDER BY name'
        )->fetchAll();
    }

    public function fetchByArticle(int $articleId): array
    {
        $statement = $this->db->prepare(
            'SELECT id, name, description
             FROM categories
             JOIN article_category ON article_category.category_id = categories.id
             WHERE article_category.article_id = :article_id
             ORDER BY categories.name
             LIMIT 1'
        );
        $statement->execute(['article_id' => $articleId]);

        return $statement->fetch();
    }
}
