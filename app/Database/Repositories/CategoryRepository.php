<?php

declare(strict_types=1);

namespace App\Database\Repositories;

use App\Entity\Category;
use PDO;

final class CategoryRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function fetchById(int $id): ?Category
    {
        $statement = $this->db->prepare('SELECT id, name, description FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);

        $row = $statement->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    /**
     * @return list<Category>
     */
    public function fetchAll(): array
    {
        $statement = $this->db->query(
            'SELECT id, name, description
             FROM categories
             ORDER BY id'
        );

        return array_map($this->hydrate(...), $statement->fetchAll());
    }

    /**
     * @return list<Category>
     */
    public function fetchNotEmpty(): array
    {
        $statement = $this->db->query(
            'SELECT id, name, description
             FROM categories
             WHERE EXISTS (SELECT 1 FROM article_category WHERE article_category.category_id = categories.id)
             ORDER BY name'
        );

        return array_map($this->hydrate(...), $statement->fetchAll());
    }

    /**
     * @return list<Category>
     */
    public function fetchByArticle(int $articleId): array
    {
        $statement = $this->db->prepare(
            'SELECT id, name, description
             FROM categories
             JOIN article_category ON article_category.category_id = categories.id
             WHERE article_category.article_id = :article_id
             ORDER BY categories.name'
        );
        $statement->execute(['article_id' => $articleId]);

        return array_map($this->hydrate(...), $statement->fetchAll());
    }

    private function hydrate(array $row): Category
    {
        return new Category(
            id: $row['id'],
            name: $row['name'],
            description: $row['description'],
        );
    }
}
