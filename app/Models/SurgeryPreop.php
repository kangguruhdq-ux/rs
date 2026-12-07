<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurgeryPreop extends Model
{
    public const READINESS_NOT_READY = 'NOT_READY';
    public const READINESS_PENDING_CLEARANCE = 'PENDING_CLEARANCE';
    public const READINESS_READY = 'READY';
    public const READINESS_CLEARED = 'CLEARED';

    protected $fillable = [
        'surgery_id',
        'allergies',
        'current_medication',
        'relevant_examination',
        'lab_results_summary',
        'radiology_results_summary',
        'anesthesia_assessment',
        'fasting_hours',
        'is_fasting_confirmed',
        'is_blood_prepared',
        'blood_type_and_crossmatch',
        'is_surgical_site_marked',
        'is_consent_verified',
        'preop_notes',
        'readiness_status',
        'cleared_at',
        'cleared_by',
    ];

    protected function casts(): array
    {
        return [
            'is_fasting_confirmed' => 'boolean',
            'is_blood_prepared' => 'boolean',
            'is_surgical_site_marked' => 'boolean',
            'is_consent_verified' => 'boolean',
            'fasting_hours' => 'integer',
            'cleared_at' => 'datetime',
        ];
    }

    public function surgery(): BelongsTo
    {
        return $this->belongsTo(Surgery::class);
    }

    public function clearedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleared_by');
    }
}
