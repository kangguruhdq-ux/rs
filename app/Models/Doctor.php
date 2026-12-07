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
        'motto',
        'schedule_note',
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

    public function surgeries(): HasMany
    {
        return $this->hasMany(Surgery::class);
    }

    public function doctorVisits(): HasMany
    {
        return $this->hasMany(DoctorVisit::class);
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

    public function getEffectiveScheduleNoteAttribute(): string
    {
        return $this->schedule_note ?: 'Jadwal sewaktu - waktu berubah. Info lebih lanjut silahkan hubungi bagian Pendaftaran.';
    }

    public function getWeeklyScheduleMatrixAttribute(): array
    {
        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            0 => 'Minggu',
        ];

        $matrix = [];
        $schedules = $this->schedules ? $this->schedules->where('status', 'ACTIVE') : collect();

        foreach ($days as $dayNum => $dayName) {
            $sch = $schedules->firstWhere('day_of_week', $dayNum);
            if ($sch) {
                $start = substr($sch->start_time, 0, 5);
                $end = substr($sch->end_time, 0, 5);
                $matrix[$dayName] = "{$start} - {$end}";
            } else {
                $matrix[$dayName] = '-';
            }
        }

        return $matrix;
    }

    public static function generateDoctorNumber(): string
    {
        $prefix = 'DOC-';
        $maxNum = 0;
        foreach (static::pluck('doctor_number') as $num) {
            if (preg_match('/DOC-(\d+)/', $num, $matches)) {
                $maxNum = max($maxNum, (int)$matches[1]);
            }
        }
        $next = $maxNum + 1;
        return sprintf('%s%04d', $prefix, $next);
    }
}
