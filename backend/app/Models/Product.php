<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = ['title', 'slug', 'sku', 'brand_id', 'category_id', 'description', 'note', 'stock', 'stock_alert', 'price', 'discount', 'thumbnail'];

    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }

    public function brand(): HasOne
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(productGallery::class, 'product_id');
    }

    public function colors(): HasMany
    {
        return $this->hasMany(ProductColor::class, 'product_id', 'id')->select('product_id', 'color_id');
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class, 'product_id', 'id')->select('product_id', 'size_id');
    }

    public function seo(): HasOne
    {
        return $this->hasOne(Seo::class, 'page_identity', 'id');
    }
}
