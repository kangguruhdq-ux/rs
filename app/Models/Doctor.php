<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'clinic_id',
        'doctor_number',
        'full_name',
        'specialization',
        'license_number',
        'education',
        'biography',
        'photo',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class);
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

    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVE');
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
                return $this->photo;
            }
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->photo) || file_exists(public_path('storage/' . $this->photo))) {
                return asset('storage/' . $this->photo);
            }
            if (file_exists(public_path('images/' . $this->photo))) {
                return asset('images/' . $this->photo);
            }
            if (file_exists(public_path($this->photo))) {
                return asset($this->photo);
            }
            return asset('storage/' . $this->photo);
        }
        $fallback = (($this->id ?? 1) % 5) ?: 5;
        return asset("images/doctor-{$fallback}.jpg");
    }

    public static function generateDoctorNumber(): string
    {
        $prefix = 'DOC-';
        $latest = static::orderBy('id', 'desc')->first();
        $next = $latest ? ($latest->id + 1) : 1;
        return sprintf('%s%04d', $prefix, $next);
    }
}
