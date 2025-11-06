<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO_INCREMENT PRIMARY KEY
            $table->string('image')->nullable()->default(null);
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('unit_id');
            $table->string('name', 100);
            $table->string('code', 50);
            $table->decimal('cost_price', 10, 2);
            $table->decimal('sale_price', 10, 2);
            $table->decimal('stock_qty', 10, 2)->default(0);
            $table->decimal('alert_qty', 10, 2)->default(5);
            $table->boolean('status')->default(1);
            $table->timestamps(); // created_at & updated_at auto handle করবে
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
