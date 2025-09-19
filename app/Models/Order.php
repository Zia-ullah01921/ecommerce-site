<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable    = [
        'product_id',
        'product_name',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'status',
    ];

    // Relation with Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
}
