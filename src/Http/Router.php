<?php

declare(strict_types=1);

namespace Core\Http;

use Core\Container;
use Core\Http\Exceptions\NotFoundException;
use ReflectionException;

final class Router
{
    /**
     * @var array<string, array{class-string, string}>
     */
    private array $routes = [];

    /**
     * @param string $pattern
     * @param array{class-string, string} $handler
     * @return void
     */
    public function add(string $pattern, array $handler): void
    {
        $regex = '#^' . str_replace('{id}', '([1-9]\d*)', $pattern) . '$#D';

        $this->routes[$regex] = $handler;
    }

    /**
     * @param string $uri
     * @param Container $container
     * @return string
     * @throws NotFoundException
     * @throws ReflectionException
     */
    public function dispatch(string $uri, Container $container): string
    {
        $path = explode('?', $uri, 2)[0];
        $path = '/' . trim($path, '/');

        foreach ($this->routes as $regex => [$controller, $method]) {
            if (preg_match($regex, $path, $matches)) {
                $ids = array_map('intval', array_slice($matches, 1));

                return $container->get($controller)->$method(...$ids);
            }
        }

        throw new NotFoundException("Маршрут не найден: $path");
    }
}
