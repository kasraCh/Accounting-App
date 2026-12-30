<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'id',
        'user_id',
        'name',
        'slug',
        'quantity',
        'buy_price',
        'sell_price',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
