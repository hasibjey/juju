<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navigation extends Model
{
    protected $fillable = ['title', 'slug', 'status'];

    // public function category(): HasMany
    // {
    //     return $this->hasMany(Category::class)->select('id', 'title', 'slug', 'navigation_id');
    // }
}
