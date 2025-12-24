<?php

namespace Database\Factories;

use App\Models\SalesItem;
use App\Models\Sales;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class SalesItemFactory extends Factory
{
    protected $model = SalesItem::class;

    public function definition()
    {
        $qty = $this->faker->randomFloat(2, 1, 50);
        $cost = $this->faker->randomFloat(2, 10, 1000);
        return [
            'sales_id' => Sales::inRandomOrder()->value('id') ?? null,
            'product_id'  => Product::inRandomOrder()->value('id') ?? null,
            'qty'         => $qty,
            'unit_price'  => $cost,
            'subtotal'    => $qty * $cost,
        ];
    }
}
