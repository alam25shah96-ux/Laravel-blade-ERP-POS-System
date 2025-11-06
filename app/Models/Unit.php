<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{

    use HasFactory;
    protected $table = 'units';
    protected $fillable = ['name'];
    


    public static function getAllUnit() {
        return self::all(); 
    }

    public static function findUnit($id) {
        return self::find($id);
    }
}
