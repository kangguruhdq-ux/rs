<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HospitalFacility extends Model
{
    protected $fillable = [
        'name',
        'description',
        'photo',
        'location',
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

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
                return $this->photo;
            }
            if (Storage::disk('public')->exists($this->photo) || file_exists(public_path('storage/' . $this->photo))) {
                return asset('storage/' . $this->photo);
            }
            if (file_exists(public_path('images/' . $this->photo))) {
                return asset('images/' . $this->photo);
            }
            if (file_exists(public_path($this->photo))) {
                return asset($this->photo);
            }
            return asset('storage/' . $this->photo);
        }
        return asset('images/facility-ward.jpg');
    }
}
