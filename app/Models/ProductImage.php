<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'color', 'image_path', 'is_primary'];

    public function getUrlAttribute()
    {
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }
        
        // Normalize: strip leading 'storage/' if present, then always prepend it once
        $path = $this->image_path;
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8); // Remove 'storage/' prefix
        }
        return asset('storage/' . $path);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
