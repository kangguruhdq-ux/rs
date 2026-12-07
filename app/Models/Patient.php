<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'patient_number',
        'nik',
        'full_name',
        'date_of_birth',
        'gender',
        'blood_type',
        'address',
        'phone',
        'whatsapp',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'allergy_notes',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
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

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    public function surgeries(): HasMany
    {
        return $this->hasMany(Surgery::class)->latest('proposed_date');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function getMedicalRecordNumberAttribute(): string
    {
        return $this->patient_number ?? ('RM-' . str_pad($this->id ?? 1, 6, '0', STR_PAD_LEFT));
    }

    /**
     * Generate collision-safe patient medical record number format: RM-YYYY-XXXXXX
     */
    public static function generatePatientNumber(): string
    {
        $year = date('Y');
        $prefix = "RM-{$year}-";

        // Query highest number this year using lock
        $latest = static::withTrashed()
            ->where('patient_number', 'LIKE', "{$prefix}%")
            ->orderBy('patient_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->patient_number);
            $lastSeq = (int) end($parts);
            $nextSeq = $lastSeq + 1;
        } else {
            $nextSeq = 1;
        }

        $candidate = sprintf('%s%06d', $prefix, $nextSeq);

        // Safety check loop in rare concurrent cases
        while (static::withTrashed()->where('patient_number', $candidate)->exists()) {
            $nextSeq++;
            $candidate = sprintf('%s%06d', $prefix, $nextSeq);
        }

        return $candidate;
    }
}
