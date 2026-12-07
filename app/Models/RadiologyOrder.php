<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RadiologyOrder extends Model
{
    public const STATUS_ORDERED = 'ORDERED';
    public const STATUS_SCHEDULED = 'SCHEDULED';
    public const STATUS_CHECKED_IN = 'CHECKED_IN';
    public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
    public const STATUS_RESULT_PENDING = 'RESULT_PENDING';
    public const STATUS_VERIFIED = 'VERIFIED';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_CANCELLED = 'CANCELLED';

    protected $fillable = [
        'order_number',
        'patient_id',
        'doctor_id',
        'medical_record_id',
        'exam_type',
        'priority',
        'clinical_indication',
        'status',
        'scheduled_at',
        'checked_in_at',
        'in_progress_at',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'in_progress_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(RadiologyResult::class);
    }

    public static function generateOrderNumber(string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "RAD-{$datePart}-";

        $latest = static::where('order_number', 'LIKE', "{$prefix}%")
            ->orderBy('order_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->order_number);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);

        while (static::where('order_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }
}
