<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OperatingRoom extends Model
{
    protected $fillable = [
        'name',
        'code',
        'room_type',
        'location',
        'equipment_notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function surgeries(): HasMany
    {
        return $this->hasMany(Surgery::class);
    }
}
