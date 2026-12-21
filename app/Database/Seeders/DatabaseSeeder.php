<?php

declare(strict_types=1);

namespace App\Database\Seeders;

use Core\Database\Seeder;
use Throwable;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->beginTransaction();

        try {
            $this->call([
                CategorySeeder::class,
                ArticleSeeder::class,
            ]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();

            throw $e;
        }
    }
}
