<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    public static function get($key, $default = null)
    {
        return self::where('key', $key)->first()?->value ?? $default;
    }

    public static function set($key, $value, $type = 'text')
    {
        return self::updateOrCreate(['key' => $key], ['value' => $value, 'type' => $type]);
    }
}
