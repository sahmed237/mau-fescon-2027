<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ParticipantCategory extends Model
{
    protected $fillable = [
        'slug',
        'label',
        'badge',
        'currency',
        'symbol',
        'amount',
        'description',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function allActive(): Collection
    {
        try {
            if (! Schema::hasTable('participant_categories')) {
                return new Collection();
            }

            return Cache::remember('participant_categories_active', 300, function () {
                return self::where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();
            });
        } catch (\Throwable) {
            return new Collection();
        }
    }

    public static function activeMap(): array
    {
        $items = self::allActive();
        if ($items->isEmpty()) {
            return User::CATEGORIES;
        }

        $map = [];
        foreach ($items as $cat) {
            $map[$cat->slug] = [
                'label' => $cat->label,
                'badge' => $cat->badge,
                'currency' => $cat->currency,
                'symbol' => $cat->symbol,
                'amount' => (float) $cat->amount,
                'description' => $cat->description,
            ];
        }

        return $map;
    }

    public static function allMap(): array
    {
        try {
            if (! Schema::hasTable('participant_categories')) {
                return User::CATEGORIES;
            }

            $items = self::orderBy('sort_order')->orderBy('id')->get();
            if ($items->isEmpty()) {
                return User::CATEGORIES;
            }

            $map = [];
            foreach ($items as $cat) {
                $map[$cat->slug] = [
                    'label' => $cat->label,
                    'badge' => $cat->badge,
                    'currency' => $cat->currency,
                    'symbol' => $cat->symbol,
                    'amount' => (float) $cat->amount,
                    'description' => $cat->description,
                ];
            }

            return $map;
        } catch (\Throwable) {
            return User::CATEGORIES;
        }
    }

    public static function clearCache(): void
    {
        Cache::forget('participant_categories_active');
    }
}
