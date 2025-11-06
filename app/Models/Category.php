<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    use HasFactory;
    protected $table = 'categories';
    protected $fillable = ['name'];
    


    public static function getAllCategory() {
        return self::all(); 
    }

    public static function findCategory($id) {
        return self::find($id);
    }
}
