<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurgeryRecovery extends Model
{
    public const STATUS_IN_PACU = 'IN_PACU';
    public const STATUS_STABLE = 'STABLE';
    public const STATUS_TRANSFERRED_TO_WARD = 'TRANSFERRED_TO_WARD';
    public const STATUS_TRANSFERRED_TO_ICU = 'TRANSFERRED_TO_ICU';
    public const STATUS_DISCHARGED = 'DISCHARGED';

    protected $fillable = [
        'surgery_id',
        'recovery_status',
        'aldrete_score',
        'vital_signs',
        'consciousness_level',
        'respiration_status',
        'circulation_status',
        'post_op_monitoring_notes',
        'discharge_criteria_met',
        'follow_up_plan',
        'responsible_nurse_id',
        'transferred_to_admission_id',
        'transferred_at',
    ];

    protected function casts(): array
    {
        return [
            'aldrete_score' => 'integer',
            'vital_signs' => 'array',
            'discharge_criteria_met' => 'boolean',
            'transferred_at' => 'datetime',
        ];
    }

    public function surgery(): BelongsTo
    {
        return $this->belongsTo(Surgery::class);
    }

    public function responsibleNurse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_nurse_id');
    }

    public function transferredToAdmission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'transferred_to_admission_id');
    }
}
