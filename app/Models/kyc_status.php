<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kyc_status extends Model
{
    use HasFactory;
    protected $fillable=['user_id', 'account_number', 'account_ifsc', 'account_Name', 'bank_name', 'status'];
}
