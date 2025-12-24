<?php

namespace Database\Factories;

use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition()
    {
        $total = $this->faker->randomFloat(2, 50, 5000);
        $paid = $this->faker->randomFloat(2, 0, $total);
        $due = number_format($total - $paid, 2, '.', '');

        return [
            // 'supplier_id'  => Supplier::inRandomOrder()->value('id') ?? null,
            'supplier_id'  =>  null,
            'invoice_no'   => 'INV-' . $this->faker->unique()->bothify('######'),
            'purchase_date'=> $this->faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
            'total_amount' => $total,
            'paid_amount'  => $paid,
            'due_amount'   => $due,
            'note'         => $this->faker->optional()->sentence(),
            'created_by'   =>  null,
            // 'created_by'   => User::inRandomOrder()->value('id') ?? null,
        ];
    }
}
