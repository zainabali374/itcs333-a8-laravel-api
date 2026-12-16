<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'stock'];

    
    protected $attributes = ['stock' => 0];

    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
    ];
}
