<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Coupon extends Model
{
    protected $fillable = [
        'stakeholder',
        'code',
        'type',
        'value',
        'min_order',
        'max_uses',
        'used_count',
        'start_date',
        'end_date',
        'status',
    ];


    public function customer(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->where('role', 'user');
    }
}
