<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    use HasFactory;
protected $fillable = [
        'user_id',
        'amount',
        'wallet_id',
        'status',
        'transaction_id',
        // Add other fields you're using for withdrawal
    ];  
}
