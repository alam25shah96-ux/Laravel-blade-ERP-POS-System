<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'invoice_no',
        'purchase_date',
        'total_amount',
        'paid_amount',
        'due_amount',
        'note',
        'created_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'total_amount'  => 'decimal:2',
        'paid_amount'   => 'decimal:2',
        'due_amount'    => 'decimal:2',
    ];

  
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
   public function items()
{
    return $this->hasMany(PurchaseItem::class);
}

}
