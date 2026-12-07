<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admission extends Model
{
    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_DISCHARGED = 'DISCHARGED';
    public const STATUS_TRANSFERRED = 'TRANSFERRED';
    public const STATUS_CANCELLED = 'CANCELLED';

    public const SOURCE_OUTPATIENT = 'OUTPATIENT';
    public const SOURCE_EMERGENCY = 'EMERGENCY';
    public const SOURCE_SURGERY = 'SURGERY';
    public const SOURCE_TRANSFER = 'TRANSFER';

    public const CONDITION_HEALED = 'HEALED';
    public const CONDITION_IMPROVED = 'IMPROVED';
    public const CONDITION_UNRESOLVED = 'UNRESOLVED';
    public const CONDITION_REFERRED = 'REFERRED';
    public const CONDITION_AGAINST_MEDICAL_ADVICE = 'AGAINST_MEDICAL_ADVICE';
    public const CONDITION_DECEASED = 'DECEASED';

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
        'admission_source',
        'insurance_type',
        'admission_notes',
        'discharge_condition',
        'home_instructions',
        'follow_up_date',
        'follow_up_doctor_id',
        'discharged_by',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'datetime',
            'discharge_date' => 'datetime',
            'follow_up_date' => 'date',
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

    public function followUpDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'follow_up_doctor_id');
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function dischargedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'discharged_by');
    }

    public function doctorVisits(): HasMany
    {
        return $this->hasMany(DoctorVisit::class)->latest('visit_datetime');
    }

    public function nursingRecords(): HasMany
    {
        return $this->hasMany(NursingRecord::class)->latest('record_datetime');
    }

    public function inpatientMedications(): HasMany
    {
        return $this->hasMany(InpatientMedication::class)->latest('administered_at');
    }

    public function surgeries(): HasMany
    {
        return $this->hasMany(Surgery::class);
    }

    public function invoice(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Invoice::class);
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
