<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceHasProduct extends Model
{
    use SoftDeletes;
    protected $fillable = [
      'invoice_id',
      'product_id',
      'payment_methode_id',
      'sales_channel_id',
      'soled_price',
       'created_at',
       'updated_at',
       'deleted_at',
    ];
}
