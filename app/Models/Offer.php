<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'title', 'description', 'image_path', 'is_active', 'category_id',
        'min_qty', 'discount_type', 'discount_value',
        'offer_type', 'bundle_qty', 'bundle_price'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'min_qty' => 'integer',
        'discount_value' => 'decimal:2',
        'bundle_qty' => 'integer',
        'bundle_price' => 'decimal:2'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
