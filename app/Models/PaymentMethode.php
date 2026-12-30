<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethode extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'id',
        'Methode',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
