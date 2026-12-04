<?php

namespace Database\Factories;

use App\Enums\Universe;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'universe' => Universe::Lena,
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'base_price' => fake()->randomFloat(2, 10, 500),
            'stock' => 25,
            'low_stock_threshold' => 5,
            'is_featured' => false,
            'is_active' => true,
            'position' => 0,
        ];
    }
}
