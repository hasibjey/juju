<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = ['title'];

    // public function size()
    // {
    //     return $this->hasMany(ProductSize::class, 'size_id', 'id');
    // }
}
