<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSize extends Model
{
    protected $fillable = ['product_id', 'size_id'];

    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class, 'size_id')->select('id', 'title');
    }
}
