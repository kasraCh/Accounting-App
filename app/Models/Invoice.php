<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'id',
        'user_id',
        'invoice_number',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
