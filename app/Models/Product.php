<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    function category()
    {
        return $this->belongsTo(Category::class)->withDefault();
    }

    function image()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'main');
    }

    function gallery()
    {
        return $this->morphMany(Image::class, 'imageable')->where('type', 'gallery');
    }

    function reviews()
    {
        return $this->hasMany(Review::class);
    }

    function order_details()
    {
        return $this->hasMany(OrderDetails::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            $product->slug = Str::slug($product->name);
        });
        static::updating(function (Product $product) {
            $product->slug = Str::slug($product->name);
        });
    }

    function getImagePathAttribute()
    {
        return $this->image
            ? asset('images/' . $this->image->path)
            : asset('images/default-category.png');
    }

    function getImageAltAttribute()
    {
        return $this->image
            ? $this->image->alt
            : 'product image';
    }
}
