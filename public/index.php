<?php

declare(strict_types=1);

use Core\Container;
use Core\Database\Database;
use Core\Http\Exceptions\NotFoundException;
use Core\View\View;

require dirname(__DIR__) . '/vendor/autoload.php';

$container = new Container();

$container = new Container();
$container->set(PDO::class, Database::connect());

/** @var \Core\Http\Router $router */
$router = require dirname(__DIR__) . '/app/Http/web.php';

try {
    echo $router->dispatch($_SERVER['REQUEST_URI'], $container);
} catch (NotFoundException) {
    http_response_code(404);
    echo $container->get(View::class)->render('404.tpl');
}
