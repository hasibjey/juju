<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Category extends Model
{
    protected $fillable = ['navigation_id', 'title', 'slug', 'status', 'index_view_position', 'image'];

    public function Navigation(): HasOne
    {
        return $this->hasOne(Navigation::class, 'id', 'navigation_id')->select('id', 'title');
    }
}
