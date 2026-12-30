<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductHasPriceHistory extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'id',
        'price_history_id',
        'product_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
