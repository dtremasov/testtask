<?php

declare(strict_types=1);

namespace Core;

use LogicException;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use ReflectionParameter;

final class Container
{
    /**
     * @var array<class-string, object>
     */
    private array $instances = [];

    /**
     * @param string $class
     * @param object $instance
     * @return void
     */
    public function set(string $class, object $instance): void
    {
        $this->instances[$class] = $instance;
    }

    /**
     * @param string $class
     * @return object
     * @throws ReflectionException
     */
    public function get(string $class): object
    {
        return $this->instances[$class] ??= $this->create($class);
    }

    /**
     * @param string $class
     * @return mixed
     * @throws ReflectionException
     */
    private function create(string $class): object
    {
        $constructor = (new ReflectionClass($class))->getConstructor();
        $dependencies = array_map($this->resolve(...), $constructor?->getParameters() ?? []);

        return new $class(...$dependencies);
    }

    /**
     * @param ReflectionParameter $parameter
     * @return object
     * @throws ReflectionException
     */
    private function resolve(ReflectionParameter $parameter): object
    {
        $type = $parameter->getType();

        if (!$type instanceof ReflectionNamedType || $type->isBuiltin()) {
            $class = $parameter->getDeclaringClass()->getName();

            throw new LogicException("Не удалось найти класс \${$parameter->getName()} в $class");
        }

        return $this->get($type->getName());
    }
}
