<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sales;
use App\Models\SalesItem;
use App\Models\role;
use App\Models\Unit;
use App\Models\Category;
use App\Models\PurchaseItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
         role::factory(5)->create();
         User::factory(10)->create();
         Product::factory()->count(2)->create();
         Purchase::factory()->count(10)->create();
         Category::factory()->count(2)->create();
         Unit::factory()->count(1)->create();
         PurchaseItem::factory()->count(20)->create();
         Sales::factory()->count(5)->create();
         SalesItem::factory()->count(5)->create();
       
        

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
