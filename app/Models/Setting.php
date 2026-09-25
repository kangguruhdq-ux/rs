<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting_{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            if (! $setting) {
                return $default;
            }

            return match ($setting->type) {
                'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                'json' => json_decode($setting->value, true),
                default => $setting->value ?? $default,
            };
        });
    }

    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'string'): static
    {
        $storedValue = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => is_string($value) ? $value : json_encode($value),
            default => (string) $value,
        };

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $storedValue,
                'group' => $group,
                'type' => $type,
            ]
        );

        Cache::forget("setting_{$key}");

        return $setting;
    }

    public static function getLogoUrl(): ?string
    {
        $logo = static::get('hospital_logo');
        if ($logo) {
            if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://')) {
                return $logo;
            }
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($logo) || file_exists(public_path('storage/' . $logo))) {
                return asset('storage/' . $logo);
            }
            if (file_exists(public_path('images/' . $logo))) {
                return asset('images/' . $logo);
            }
            if (file_exists(public_path($logo))) {
                return asset($logo);
            }
            return asset('storage/' . $logo);
        }
        return null;
    }

    public static function getExteriorImageUrl(): string
    {
        $img = static::get('hospital_exterior_image');
        if ($img) {
            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                return $img;
            }
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($img) || file_exists(public_path('storage/' . $img))) {
                return asset('storage/' . $img);
            }
            if (file_exists(public_path('images/' . $img))) {
                return asset('images/' . $img);
            }
            if (file_exists(public_path($img))) {
                return asset($img);
            }
            return asset('storage/' . $img);
        }
        return asset('images/hospital-exterior.jpg');
    }

    public static function getHeroImageUrl(): string
    {
        $img = static::get('hospital_hero_image');
        if ($img) {
            if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
                return $img;
            }
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($img) || file_exists(public_path('storage/' . $img))) {
                return asset('storage/' . $img);
            }
            if (file_exists(public_path('images/' . $img))) {
                return asset('images/' . $img);
            }
            if (file_exists(public_path($img))) {
                return asset($img);
            }
            return asset('storage/' . $img);
        }
        return asset('images/hospital-exterior.jpg');
    }
}
