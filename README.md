# Blogy

Блог с категориями и статьями на чистом PHP, MySQL и Smarty, без фреймворков.

## Стек

- PHP 8.3 (код совместим с 8.1+), PDO
- MySQL 8.4
- Smarty 5
- Docker: nginx, php-fpm, mysql, sass

## Запуск

Нужен только Docker.

```bash
cp .env.example .env
docker compose up -d --build --wait
docker compose exec php composer install
docker compose exec php php bin/seed.php
```

Сайт откроется на http://localhost:8081. Порт задаётся в `.env` (`APP_PORT`).

- Таблицы создаются автоматически при первом запуске MySQL: скрипт [docker/mysql/init.sql](docker/mysql/init.sql).

## Страницы

| Адрес | Что выводит |
|---|---|
| `/` | категории, в которых есть статьи, и по 3 последние статьи в каждой |
| `/category/{id}?sort=date\|views&page=N` | описание категории, список статей с сортировкой и пагинацией |
| `/article/{id}` | статья целиком, счётчик просмотров и 3 похожие статьи |

## Использование ИИ
Использовался Claude для превращения страницы в шаблоны.
