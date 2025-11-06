<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use App\Models\role;

class User extends Authenticatable  
{
    use HasFactory, Notifiable;     

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'role_id',
        'photo',
        'password',
    ];

   
    public function role()
    {
        return $this->belongsTo(role::class);
    }

   
    public static function getAllUser()
    {
        return self::all();
    }

    public static function findUser($id)
    {
        return self::find($id);
    }
}
