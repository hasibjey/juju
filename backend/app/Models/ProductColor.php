<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductColor extends Model
{
    protected $fillable = ['product_id', 'color_id'];

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class, 'color_id')->select('id', 'name', 'code');
    }
}
