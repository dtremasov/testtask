<?php

declare(strict_types=1);

namespace App\Database\Seeders;

use Core\Database\Seeder;
use DateTimeImmutable;
use Random\RandomException;
use RuntimeException;

final class ArticleSeeder extends Seeder
{
    private const ARTICLES = [
        ['title' => 'Как выбрать ноутбук для работы', 'categories' => ['Технологии', 'Кофе и еда']],
        ['title' => 'Как сварить кофе в турке', 'categories' => ['Кофе и еда']],
        ['title' => 'Базовый гардероб на каждый день', 'categories' => ['Стиль']],
        ['title' => 'Как наладить режим сна', 'categories' => ['Здоровье', 'Технологии']],
        ['title' => 'Почему тесты экономят время', 'categories' => ['Технологии']],
        ['title' => 'Эспрессо дома: первые шаги', 'categories' => ['Кофе и еда']],
        ['title' => 'Как выбрать кожаную сумку', 'categories' => ['Стиль', 'Здоровье']],
        ['title' => 'Разминка для тех, кто сидит весь день', 'categories' => ['Здоровье']],
        ['title' => 'Пять привычек хорошего разработчика', 'categories' => ['Технологии']],
        ['title' => 'Завтрак за десять минут', 'categories' => ['Кофе и еда', 'Стиль']],
        ['title' => 'Сочетаем цвета без правил', 'categories' => ['Стиль']],
        ['title' => 'Прогулки вместо спортзала', 'categories' => ['Здоровье']],
        ['title' => 'Что такое контейнеры простыми словами', 'categories' => ['Технологии', 'Кофе и еда']],
        ['title' => 'Какой помол выбрать', 'categories' => ['Кофе и еда']],
        ['title' => 'Уход за обувью зимой', 'categories' => ['Стиль']],
        ['title' => 'Как пить достаточно воды', 'categories' => ['Здоровье', 'Технологии']],
        ['title' => 'Как устроены индексы в базе данных', 'categories' => ['Технологии']],
        ['title' => 'Хлеб на закваске без ошибок', 'categories' => ['Кофе и еда']],
        ['title' => 'Одна рубашка и пять образов', 'categories' => ['Стиль', 'Здоровье']],
        ['title' => 'Отдых, после которого есть силы', 'categories' => ['Здоровье']],
        ['title' => 'Резервные копии: с чего начать', 'categories' => ['Технологии']],
        ['title' => 'Три соуса для пасты', 'categories' => ['Кофе и еда', 'Стиль']],
        ['title' => 'Как разобрать шкаф за вечер', 'categories' => ['Стиль']],
        ['title' => 'Первые шаги в беге', 'categories' => ['Здоровье']],
        ['title' => 'Чистый код без фанатизма', 'categories' => ['Технологии', 'Кофе и еда']],
        ['title' => 'Как хранить кофейные зёрна', 'categories' => ['Кофе и еда']],
        ['title' => 'Аксессуары, которые не устареют', 'categories' => ['Стиль']],
        ['title' => 'Как снизить нагрузку на глаза', 'categories' => ['Здоровье', 'Технологии']],
        ['title' => 'Как читать чужой код', 'categories' => ['Технологии']],
        ['title' => 'Суп, который всегда получается', 'categories' => ['Кофе и еда']],
        ['title' => 'Что надеть в поездку', 'categories' => ['Стиль', 'Здоровье']],
        ['title' => 'Утро без телефона', 'categories' => ['Здоровье']],
        ['title' => 'Безопасные пароли на каждый день', 'categories' => ['Технологии']],
        ['title' => 'Фильтр-кофе для начинающих', 'categories' => ['Кофе и еда', 'Стиль']],
        ['title' => 'Как отличить качественную ткань', 'categories' => ['Стиль']],
        ['title' => 'Как не бросить тренировки', 'categories' => ['Здоровье']],
        ['title' => 'Зачем нужен контроль версий', 'categories' => ['Технологии', 'Кофе и еда']],
        ['title' => 'Что приготовить на неделю вперёд', 'categories' => ['Кофе и еда']],
        ['title' => 'Винтаж: где искать и как носить', 'categories' => ['Стиль']],
        ['title' => 'Перерывы, которые помогают работать', 'categories' => ['Здоровье', 'Технологии']],
    ];

    private const IMAGES = [
        'placeholder-1.svg',
        'placeholder-2.svg',
        'placeholder-3.svg',
        'placeholder-4.svg',
        'placeholder-5.svg',
        'placeholder-6.svg',
    ];

    private const DESCRIPTION = 'Коротко о главном: %s. Простые советы, которые легко применить уже сегодня.';

    private const PARAGRAPHS = [
        'Начать проще, чем кажется. Не пытайтесь сразу сделать всё идеально: выберите один небольшой шаг и доведите его до конца.',
        'Самая частая ошибка — спешка. Уделите немного времени подготовке, и большинства проблем удастся избежать.',
        'Полезно записывать, что сработало, а что нет. Через несколько недель заметки подскажут больше, чем любые общие советы.',
        'Не обязательно покупать самое дорогое. Гораздо важнее понимать, какую задачу вы решаете и что для вас действительно важно.',
        'Если что-то не получается, вернитесь на шаг назад. Чаще всего причина находится в самом начале.',
        'Результат складывается из мелочей. Регулярность здесь важнее, чем редкие большие усилия.',
    ];

    /**
     * @return void
     * @throws RandomException
     */
    public function run(): void
    {
        $now = new DateTimeImmutable();

        $insert = $this->db->prepare(
            'INSERT INTO articles (image, title, description, content, views, published_at)
             VALUES (:image, :title, :description, :content, :views, :published_at)'
        );

        foreach (self::ARTICLES as $index => $article) {
            $insert->execute([
                'image' => self::IMAGES[$index % count(self::IMAGES)],
                'title' => $article['title'],
                'description' => sprintf(self::DESCRIPTION, $article['title']),
                'content' => $this->randomContent(),
                'views' => random_int(0, 5000),
                'published_at' => $now->modify("-$index days")->format('Y-m-d H:i:s'),
            ]);

            $this->attachCategories((int) $this->db->lastInsertId(), $article['categories']);
        }
    }

    /**
     * @param int $articleId
     * @param array $names
     * @return void
     */
    private function attachCategories(int $articleId, array $names): void
    {
        $find = $this->db->prepare('SELECT id FROM categories WHERE name = :name LIMIT 1');
        $insert = $this->db->prepare(
            'INSERT INTO article_category (article_id, category_id) VALUES (:article_id, :category_id)'
        );

        foreach ($names as $name) {
            $find->execute(['name' => $name]);
            $categoryId = $find->fetchColumn();

            if ($categoryId === false) {
                throw new RuntimeException("Категория не найдена: $name");
            }

            $insert->execute(['article_id' => $articleId, 'category_id' => $categoryId]);
        }
    }

    /**
     * @return string
     */
    private function randomContent(): string
    {
        $paragraphs = self::PARAGRAPHS;
        shuffle($paragraphs);

        return implode("\n\n", array_slice($paragraphs, 0, 4));
    }
}
