<?php

declare(strict_types=1);

use App\Database\Seeders\DatabaseSeeder;
use Core\Database\Database;

require dirname(__DIR__) . '/vendor/autoload.php';

(new DatabaseSeeder(Database::connect()))->run();
