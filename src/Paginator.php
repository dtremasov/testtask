<?php

declare(strict_types=1);

namespace Core;

final class Paginator
{
    public readonly int $pagesCount;

    /**
     * @param int $total
     * @param int $perPage
     * @param int $page
     */
    public function __construct(
        int $total,
        public readonly int $perPage,
        public readonly int $page,
    ) {
        $this->pagesCount = max(1, (int) ceil($total / $perPage));
    }

    /**
     * @return bool
     */
    public function pageExists(): bool
    {
        return $this->page >= 1 && $this->page <= $this->pagesCount;
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }
}
