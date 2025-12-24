<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    use HasFactory;

    protected $fillable = [

        'invoice_no',
        'date',
        'customer_id' ,
        'customer_phone' ,
        'total_amount',
        'paid_amount',
        'due_amount',
       
    ];

    protected $casts = [
        'date' => 'date',
        'total_amount'  => 'decimal:2',
        'paid_amount'   => 'decimal:2',
        'due_amount'    => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(SalesItem::class, 'sales_id');
    }
}
