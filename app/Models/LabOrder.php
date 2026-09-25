<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LabOrder extends Model
{
    public const STATUS_ORDERED = 'ORDERED';
    public const STATUS_SAMPLE_COLLECTED = 'SAMPLE_COLLECTED';
    public const STATUS_PROCESSING = 'PROCESSING';
    public const STATUS_RESULT_READY = 'RESULT_READY';
    public const STATUS_VERIFIED = 'VERIFIED';
    public const STATUS_CANCELLED = 'CANCELLED';

    protected $fillable = [
        'order_number',
        'patient_id',
        'doctor_id',
        'medical_record_id',
        'clinical_notes',
        'status',
        'sample_collected_at',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'sample_collected_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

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

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(LabOrderItem::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(LabResult::class);
    }

    public static function generateOrderNumber(string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "LAB-{$datePart}-";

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
