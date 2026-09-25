<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admission extends Model
{
    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_DISCHARGED = 'DISCHARGED';
    public const STATUS_TRANSFERRED = 'TRANSFERRED';
    public const STATUS_CANCELLED = 'CANCELLED';

    protected $fillable = [
        'admission_number',
        'patient_id',
        'doctor_id',
        'bed_id',
        'active_bed_lock',
        'admission_date',
        'discharge_date',
        'diagnosis_initial',
        'diagnosis_discharge',
        'status',
        'discharged_by',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'datetime',
            'discharge_date' => 'datetime',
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

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function dischargedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'discharged_by');
    }

    public static function generateAdmissionNumber(string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "ADM-{$datePart}-";

        $latest = static::where('admission_number', 'LIKE', "{$prefix}%")
            ->orderBy('admission_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->admission_number);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);

        while (static::where('admission_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }
}
