<?php

namespace Database\Factories;

use App\Models\Sales;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SalesFactory extends Factory
{
    protected $model = Sales::class;

    public function definition()
    {
        $total = $this->faker->randomFloat(2, 50, 5000);
        $paid = $this->faker->randomFloat(2, 0, $total);
        $due = number_format($total - $paid, 2, '.', '');

        return [
            
            'invoice_no'   => null,
            'date'=> $this->faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
            'customer_id' => Sales::inRandomOrder()->value('id') ?? null,
            'customer_phone' => $this->faker->phoneNumber(),
            'total_amount' => $total,
            'paid_amount'  => $paid,
            'due_amount'   => $due,
           
        ];
    }
}
