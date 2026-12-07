<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NursingRecord extends Model
{
    public const SHIFT_MORNING = 'MORNING';
    public const SHIFT_AFTERNOON = 'AFTERNOON';
    public const SHIFT_NIGHT = 'NIGHT';

    protected $fillable = [
        'admission_id',
        'nurse_id',
        'record_datetime',
        'shift',
        'patient_condition',
        'systolic',
        'diastolic',
        'heart_rate',
        'respiratory_rate',
        'temperature',
        'oxygen_saturation',
        'pain_scale',
        'gcs',
        'nursing_assessment',
        'nursing_intervention',
        'nursing_evaluation',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'record_datetime' => 'datetime',
            'temperature' => 'decimal:1',
            'oxygen_saturation' => 'decimal:1',
            'systolic' => 'integer',
            'diastolic' => 'integer',
            'heart_rate' => 'integer',
            'respiratory_rate' => 'integer',
            'pain_scale' => 'integer',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function nurse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }
}
