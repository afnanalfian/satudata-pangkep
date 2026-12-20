<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = cache()->rememberForever('settings.all', fn () => static::pluck('value', 'key')->all());

        return $all[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        cache()->forget('settings.all');
    }

    protected static function booted(): void
    {
        static::saved(fn () => cache()->forget('settings.all'));
        static::deleted(fn () => cache()->forget('settings.all'));
    }
}
