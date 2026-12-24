<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'value',
])]
class Setting extends Model
{
    /**
     * Retrieve a single setting value by key with an optional default.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    /**
     * Retrieve multiple settings as an associative key => value array.
     *
     * @param  array<int, string>  $keys
     * @return array<string, string|null>
     */
    public static function getValues(array $keys): array
    {
        return static::query()
            ->whereIn('key', $keys)
            ->pluck('value', 'key')
            ->all();
    }
}
