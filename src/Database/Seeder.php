<?php

declare(strict_types=1);

namespace Core\Database;

use PDO;

abstract class Seeder
{
    final public function __construct(protected readonly PDO $db)
    {
    }

    abstract public function run(): void;

    /**
     * @param list<class-string<Seeder>> $seeders
     */
    protected function call(array $seeders): void
    {
        foreach ($seeders as $seeder) {
            (new $seeder($this->db))->run();

            echo "$seeder: готово\n";
        }
    }
}
