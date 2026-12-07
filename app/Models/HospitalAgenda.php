<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HospitalAgenda extends Model
{
    protected $table = 'hospital_agendas';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'event_date',
        'time_start',
        'time_end',
        'location',
        'speaker',
        'image',
        'description',
        'quota',
        'registration_url',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_active' => 'boolean',
            'quota' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            if (Storage::disk('public')->exists($this->image) || file_exists(public_path('storage/' . $this->image))) {
                return asset('storage/' . $this->image);
            }
            if (file_exists(public_path('images/' . $this->image))) {
                return asset('images/' . $this->image);
            }
        }

        return asset('images/article-1.jpg');
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->event_date ? $this->event_date->translatedFormat('l, d F Y') : '-';
    }
}
