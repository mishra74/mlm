<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\WalletTransaction;
use App\Models\User;

class wallet extends Model
{
    use HasFactory;
    protected $fillable=['user_id','balance'];
    
    public function user()
{
    return $this->belongsTo(User::class);
}

public function transactions()
{
    return $this->hasMany(WalletTransaction::class);
}
}
