<?php

namespace Database\Factories;

use App\Models\PurchaseItem;
use App\Models\Purchase;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseItemFactory extends Factory
{
    protected $model = PurchaseItem::class;

    public function definition()
    {
        $qty = $this->faker->randomFloat(2, 1, 50);
        $cost = $this->faker->randomFloat(2, 10, 1000);
        return [
            'purchase_id' => Purchase::inRandomOrder()->value('id') ?? null,
            'product_id'  => Product::inRandomOrder()->value('id') ?? null,
            'qty'         => $qty,
            'unit_price'  => $cost,
            'subtotal'    => $qty * $cost,
        ];
    }
}
