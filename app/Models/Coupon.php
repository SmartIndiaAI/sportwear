<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_order_amount', 'is_active', 'expires_at', 'quantity', 'used_count', 'category_id'];
    protected $casts = ['expires_at' => 'datetime', 'is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isAvailable()
    {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->quantity != -1 && $this->used_count >= $this->quantity) return false;
        return true;
    }
}
