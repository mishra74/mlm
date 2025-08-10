<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class packages extends Model
{
    use HasFactory;
    protected $fillable = [
        'Package_name', 'block', 'validity', 'cost','rate'
    ];
    
    public function purchase()
{
    return $this->hasOne(Purchase::class, 'package_id');
}


}
