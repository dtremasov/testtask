<?php

declare(strict_types=1);

namespace App\Http\Controller;

final class HomeController
{
    private const ARTICLES_PER_CATEGORY = 3;

    public function __construct(
    ) {
    }

    public function index(): string
    {
        return 'HomeController: index method';
    }
}
