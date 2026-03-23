<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryPartner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'api_key',
        'api_url',
        'base_price',
        'estimated_days',
        'is_active',
        'tracking_url_format'
    ];
}
