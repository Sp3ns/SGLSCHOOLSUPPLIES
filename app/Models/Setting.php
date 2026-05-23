<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Setting Model - Key-value store for app configuration.
 * Usage: Setting::get('store_name', 'Default Store')
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key, with optional default.
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value (create or update).
     */
    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
