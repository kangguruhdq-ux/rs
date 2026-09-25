<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
