<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'record_number',
        'patient_id',
        'doctor_id',
        'appointment_id',
        'visit_date',
        'chief_complaint',
        'vital_signs',
        'physical_examination',
        'diagnosis',
        'treatment',
        'notes',
        'follow_up_date',
        'is_amended',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'follow_up_date' => 'date',
            'vital_signs' => 'array',
            'is_amended' => 'boolean',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(MedicalRecordVersion::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function labOrders(): HasMany
    {
        return $this->hasMany(LabOrder::class);
    }

    public function radiologyOrders(): HasMany
    {
        return $this->hasMany(RadiologyOrder::class);
    }

    public static function generateRecordNumber(string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "MR-{$datePart}-";

        $latest = static::withTrashed()
            ->where('record_number', 'LIKE', "{$prefix}%")
            ->orderBy('record_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->record_number);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);

        while (static::withTrashed()->where('record_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }

    public function getIcd10CodeAttribute(): ?string
    {
        if (preg_match('/\[([A-Z][0-9]{1,2}(?:\.[0-9]{1,2})?)\]|\(([A-Z][0-9]{1,2}(?:\.[0-9]{1,2})?)\)/i', $this->diagnosis ?? '', $matches)) {
            return strtoupper($matches[1] ?: $matches[2]);
        }
        return null;
    }
}
