<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user_profile extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'phone_no',
        'whats_app_no',
        'user_id',
        'responser_id',
        'country', 
        'gender',
        'state', 
        'city', 
        'address',
         'profile_image'
    ];
      
}
