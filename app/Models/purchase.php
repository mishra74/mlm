<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\packages;

class purchase extends Model
{
    use HasFactory;
    protected $fillable = [
        'package_id','user_id', 'date', 'validity', 'cost'
    ];

    public function packages() // NOT "packages"
{
    return $this->belongsTo(packages::class, 'package_id');
}

}
