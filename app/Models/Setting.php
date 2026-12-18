<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'is_secret',
    ];

    protected function casts(): array
    {
        return [
            'is_secret' => 'boolean',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', bool $isSecret = false): void
    {
        self::updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? ''),
                'is_secret' => $isSecret,
            ]
        );

        Cache::forget('conference_settings');
    }

    public static function allCached(): array
    {
        try {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Cache::remember('conference_settings', 300, function () {
                return self::query()->pluck('value', 'key')->toArray();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public static function clearCache(): void
    {
        Cache::forget('conference_settings');
    }
}
