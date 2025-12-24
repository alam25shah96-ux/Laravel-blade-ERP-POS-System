<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'product_id',
        'qty',
        'unit_price',
        'subtotal',
    ];

    // Purchase relation
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    // Product relation
    public function product()
    {
        return $this->belongsTo(Product::class);
    }


}
