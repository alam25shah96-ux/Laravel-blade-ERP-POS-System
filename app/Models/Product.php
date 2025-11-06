<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'image',
        'category_id',
        'unit_id',
        'name',
        'code',
        'cost_price',
        'sale_price',
        'stock_qty',
        'alert_qty',
        'status',
    ];
}
