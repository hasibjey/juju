<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Address extends Model
{
    protected $fillable = [
        'stakeholder_id',
        'country',
        'division_id',
        'district_id',
        'upazila_id',
        'post_code',
    ];

    public function division(): HasOne
    {
        return $this->hasOne(Division::class, 'id', 'division_id')->select('id', 'name');
    }

    public function district(): HasOne
    {
        return $this->hasOne(District::class, 'id', 'district_id')->select('id', 'division_id', 'name');
    }

    public function upazila(): HasOne
    {
        return $this->hasOne(Upazila::class, 'id', 'upazila_id')->select('id', 'district_id', 'name');
    }
}
