<?php

declare(strict_types=1);

namespace App\Database\Seeders;

use Core\Database\Seeder;

final class CategorySeeder extends Seeder
{
    private const CATEGORIES = [
        ['name' => 'Технологии', 'description' => 'Разработка, гаджеты и всё, что меняет нашу работу.'],
        ['name' => 'Кофе и еда', 'description' => 'Рецепты, кофейные эксперименты и простая домашняя кухня.'],
        ['name' => 'Стиль', 'description' => 'Вещи, которые служат долго, и спокойный взгляд на моду.'],
        ['name' => 'Здоровье', 'description' => 'Сон, движение и полезные привычки без крайностей.'],
        ['name' => 'Путешествия', 'description' => 'Маршруты и заметки о поездках. Скоро здесь появятся статьи.'],
    ];

    /**
     * @return void
     */
    public function run(): void
    {
        $insert = $this->db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');

        foreach (self::CATEGORIES as $category) {
            $insert->execute($category);
        }
    }
}
