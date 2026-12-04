<?php

namespace Database\Factories;

use App\Enums\Universe;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'universe' => Universe::Lena,
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'icon' => 'flame',
            'position' => 0,
            'is_active' => true,
        ];
    }
}
