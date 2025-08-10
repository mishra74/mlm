<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class monthly_bonuse extends Model
{
    use HasFactory;
    protected $fillable=['user_id','join_id','payment_type','payment_type'];
     
}
