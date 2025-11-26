<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    function products()
    {
        return $this->hasMany(Product::class);
    }

    function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            $category->slug = Str::slug($category->name);
        });
        static::updating(function (Category $category) {
            $category->slug = Str::slug($category->name);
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
            : 'category image';
    }
}
