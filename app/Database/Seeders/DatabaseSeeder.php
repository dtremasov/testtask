<?php

declare(strict_types=1);

namespace App\Database\Seeders;

use Core\Database\Seeder;
use Throwable;

final class DatabaseSeeder extends Seeder
{
    /**
     * @return void
     * @throws Throwable
     */
    public function run(): void
    {
        $this->clearTables();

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

    /**
     * @return void
     */
    private function clearTables(): void
    {
        $this->db->exec('SET FOREIGN_KEY_CHECKS = 0');

        try {
            $this->db->exec('TRUNCATE TABLE article_category');
            $this->db->exec('TRUNCATE TABLE articles');
            $this->db->exec('TRUNCATE TABLE categories');
        } finally {
            $this->db->exec('SET FOREIGN_KEY_CHECKS = 1');
        }
    }
}
