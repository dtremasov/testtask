<?php

declare(strict_types=1);

namespace App\Http\Controller;

final class CategoryController
{
    public function __construct(
    ) {
    }

    public function show(int $id): string
    {
        return 'CategoryController: show method';
    }
}
