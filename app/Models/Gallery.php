<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Gallery extends Model
{
     use HasFactory;
    protected $table = 'galleries';
      protected $fillable = [
        'user_id',
        'image'
      
      ];


    public static function getGallery() {
        return self::all(); 
    }
}
