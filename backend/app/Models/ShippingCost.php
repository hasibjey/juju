<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ShippingCost extends Model
{
    protected $fillable = ['division', 'cost'];

    public function division(): HasOne
    {
        return $this->hasOne(Division::class, 'id', 'division_id');
    }
}
