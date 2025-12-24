<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('purchase_items', function (Blueprint $table) {
            $table->bigIncrements('id'); // primary key
            $table->unsignedBigInteger('purchase_id')->index(); // purchase reference
            $table->unsignedBigInteger('product_id')->index(); // product reference
            $table->decimal('qty', 10, 2)->default(0.00); // quantity
            $table->decimal('unit_price', 10, 2)->default(0.00); // unit cost
            $table->decimal('subtotal', 10, 2)->default(0.00); // qty * cost_price
            $table->timestamps(); // created_at, updated_at

            // optional foreign keys (comment if related tables না থাকলে)
            // $table->foreign('purchase_id')->references('id')->on('purchases')->onDelete('cascade');
            // $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
