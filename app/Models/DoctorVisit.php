<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorVisit extends Model
{
    protected $fillable = [
        'admission_id',
        'doctor_id',
        'visit_datetime',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'orders',
        'vital_signs',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visit_datetime' => 'datetime',
            'vital_signs' => 'array',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
