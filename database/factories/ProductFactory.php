<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => fake()->numberBetween(1, 5),
            'unit_id' => fake()->numberBetween(1, 5),
            'name' => fake()->words(2, true),
            'code' => strtoupper(fake()->bothify('PRD###')),
            'cost_price' => fake()->randomFloat(2, 50, 200),
            'sale_price' => fake()->randomFloat(2, 200, 500),
            'stock_qty' => fake()->randomFloat(2, 0, 100),
            'alert_qty' => fake()->randomFloat(2, 5, 20),
            'status' => fake()->boolean(90), // 90% chance active
        ];
    }
}
