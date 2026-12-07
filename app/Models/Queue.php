<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    public const STATUS_WAITING = 'WAITING';
    public const STATUS_CALLED = 'CALLED';
    public const STATUS_SERVING = 'SERVING';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_SKIPPED = 'SKIPPED';
    public const STATUS_NO_SHOW = 'NO_SHOW';
    public const STATUS_CANCELLED = 'CANCELLED';
    public const STATUS_TRANSFERRED = 'TRANSFERRED';

    public const PRIORITY_GERIATRIC = 'GERIATRIC';
    public const PRIORITY_DISABILITY = 'DISABILITY';
    public const PRIORITY_EMERGENCY = 'EMERGENCY_TRIAGE';
    public const PRIORITY_PEDIATRIC = 'PEDIATRIC_ACUTE';
    public const PRIORITY_PREGNANT = 'PREGNANT';
    public const PRIORITY_VIP = 'VIP';

    protected $fillable = [
        'appointment_id',
        'clinic_id',
        'doctor_id',
        'queue_date',
        'queue_number',
        'sequence',
        'queue_lock_key',
        'status',
        'priority_type',
        'priority_reason',
        'priority_authorized_by',
        'priority_authorized_at',
        'called_at',
        'served_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'queue_date' => 'date',
            'sequence' => 'integer',
            'priority_authorized_at' => 'datetime',
            'called_at' => 'datetime',
            'served_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function priorityAuthorizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'priority_authorized_by');
    }

    public function isPriority(): bool
    {
        return ! empty($this->priority_type);
    }

    public function getPriorityLabelAttribute(): ?string
    {
        return match ($this->priority_type) {
            self::PRIORITY_GERIATRIC => 'Lansia (Geriatri)',
            self::PRIORITY_DISABILITY => 'Disabilitas',
            self::PRIORITY_EMERGENCY => 'Triage Darurat',
            self::PRIORITY_PEDIATRIC => 'Anak Akut',
            self::PRIORITY_PREGNANT => 'Ibu Hamil',
            self::PRIORITY_VIP => 'VIP Prioritas',
            default => $this->priority_type,
        };
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
