<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LenaCatalogSeeder::class,
            Ps5CatalogSeeder::class,
            Ps5CatalogExtensionSeeder::class,
            LogisticsAndContentSeeder::class,
            ProductReviewSeeder::class,
            Ps5RealCatalogSeeder::class,
        ]);
    }
}
