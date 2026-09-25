<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HospitalService extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'icon',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            if (file_exists(public_path('storage/' . $this->image))) {
                return asset('storage/' . $this->image);
            }
            if (file_exists(public_path('images/' . $this->image))) {
                return asset('images/' . $this->image);
            }
            if (file_exists(public_path($this->image))) {
                return asset($this->image);
            }
        }
        return asset('images/facility-lab.jpg');
    }

    public function getNameAttribute(): string
    {
        return $this->title ?? '';
    }

    public function getCodeAttribute(): string
    {
        return 'SRV-' . str_pad((string)($this->id ?? 1), 3, '0', STR_PAD_LEFT);
    }

    public function getBasePriceAttribute(): float
    {
        return match($this->id) {
            1 => 150000,
            2 => 250000,
            3 => 200000,
            4 => 350000,
            5 => 450000,
            6 => 50000,
            default => 125000,
        };
    }

    public function getIsEmergencyAttribute(): bool
    {
        $text = strtolower(($this->title ?? '') . ' ' . ($this->category ?? ''));
        return str_contains($text, 'darurat') || str_contains($text, 'igd');
    }
}
