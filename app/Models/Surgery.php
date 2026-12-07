<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Surgery extends Model
{
    public const STATUS_REQUESTED = 'REQUESTED';
    public const STATUS_PRE_OP = 'PRE_OP';
    public const STATUS_SCHEDULED = 'SCHEDULED';
    public const STATUS_READY = 'READY';
    public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
    public const STATUS_RECOVERY = 'RECOVERY';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_CANCELLED = 'CANCELLED';

    public const PRIORITY_ELECTIVE = 'ELECTIVE';
    public const PRIORITY_URGENT = 'URGENT';
    public const PRIORITY_EMERGENCY = 'EMERGENCY';

    public const CATEGORY_MINOR = 'MINOR';
    public const CATEGORY_MEDIUM = 'MEDIUM';
    public const CATEGORY_MAJOR = 'MAJOR';
    public const CATEGORY_SPECIAL = 'SPECIAL';

    protected $fillable = [
        'surgery_number',
        'patient_id',
        'doctor_id',
        'appointment_id',
        'admission_id',
        'operating_room_id',
        'procedure_name',
        'procedure_category',
        'indication',
        'diagnosis',
        'priority',
        'anesthesia_type',
        'anesthesiologist_id',
        'proposed_date',
        'scheduled_start_time',
        'scheduled_end_time',
        'estimated_duration_minutes',
        'status',
        'cancellation_reason',
        'cancelled_at',
        'cancelled_by',
        'notes',
        'requested_by',
    ];

    protected function casts(): array
    {
        return [
            'proposed_date' => 'date',
            'scheduled_start_time' => 'datetime',
            'scheduled_end_time' => 'datetime',
            'cancelled_at' => 'datetime',
            'estimated_duration_minutes' => 'integer',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class); // Lead Surgeon
    }

    public function anesthesiologist(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'anesthesiologist_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function operatingRoom(): BelongsTo
    {
        return $this->belongsTo(OperatingRoom::class);
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(SurgeryTeamMember::class);
    }

    public function preop(): HasOne
    {
        return $this->hasOne(SurgeryPreop::class);
    }

    public function consent(): HasOne
    {
        return $this->hasOne(SurgeryConsent::class);
    }

    public function record(): HasOne
    {
        return $this->hasOne(SurgeryRecord::class);
    }

    public function recovery(): HasOne
    {
        return $this->hasOne(SurgeryRecovery::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public static function generateSurgeryNumber(?string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "SUR-{$datePart}-";

        $latest = static::where('surgery_number', 'LIKE', "{$prefix}%")
            ->orderBy('surgery_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->surgery_number);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);

        while (static::where('surgery_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }

    public function isPendingPreOp(): bool
    {
        return in_array($this->status, [self::STATUS_REQUESTED, self::STATUS_PRE_OP]);
    }

    public function isScheduled(): bool
    {
        return $this->status === self::STATUS_SCHEDULED;
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function isRecovery(): bool
    {
        return $this->status === self::STATUS_RECOVERY;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }
}
