<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



 class role extends Model
{   
     use HasFactory;
    protected $table = 'roles';
      protected $fillable = [
        'name'];


    public static function getRoles() {
        return self::all(); 
    }

    // public static function findRole($id) {
    //     return self::find($id);
    // }
}

