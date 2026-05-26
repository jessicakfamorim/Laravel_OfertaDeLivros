<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'name',
        'estimated_price',
        'paid_price',
        'user_id'
    ];
}
