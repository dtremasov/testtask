<?php

declare(strict_types=1);

use App\Http\Controller\ArticleController;
use App\Http\Controller\CategoryController;
use App\Http\Controller\HomeController;
use Core\Http\Router;

$router = new Router();
$router->add('/', [HomeController::class, 'index']);
$router->add('/category/{id}', [CategoryController::class, 'show']);
$router->add('/article/{id}', [ArticleController::class, 'show']);

return $router;
