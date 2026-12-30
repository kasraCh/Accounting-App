<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PriceHistory extends Model
{
    use SoftDeletes;
    protected $fillable = [
      'id',
      'current_price',
      'created_at',
      'updated_at',
      'deleted_at',
    ];
}
