<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'invoice',
        'total',
        'discount',
        'tax',
        'shipping',
        'grated_total',
        'payment_type',
        'payment_status',
        'status'
    ];

    public function products(): HasMany
    {
        return $this->hasMany(OrderProduct::class, 'order_id', 'id');
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Stakeholder::class, 'id', 'customer_id');
    }
}
