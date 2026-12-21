<?php

declare(strict_types=1);

namespace App\Entity;

use DateTimeImmutable;

final class Article
{
    /**
     * @param string|null $content null в списках: там текст не выбирается
     */
    public function __construct(
        public readonly int $id,
        public readonly string $image,
        public readonly string $title,
        public readonly string $description,
        public readonly int $views,
        public readonly DateTimeImmutable $publishedAt,
        public readonly ?string $content = null,
    ) {
    }
}
