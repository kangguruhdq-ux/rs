<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorSchedule extends Model
{
    protected $fillable = [
        'doctor_id',
        'clinic_id',
        'day_of_week',
        'start_time',
        'end_time',
        'consultation_duration',
        'quota',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'consultation_duration' => 'integer',
            'quota' => 'integer',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function getDayNameAttribute(): string
    {
        return match ($this->day_of_week) {
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => 'Unknown',
        };
    }

    /**
     * Compute slots and availability for a specific target date
     */
    public function getSlotsForDate(string $date): array
    {
        $slots = [];
        $startTime = Carbon::parse("{$date} {$this->start_time}", 'Asia/Jakarta');
        $endTime = Carbon::parse("{$date} {$this->end_time}", 'Asia/Jakarta');
        $duration = $this->consultation_duration > 0 ? $this->consultation_duration : 15;

        // Fetch already active booked appointments
        $bookedAppointments = Appointment::where('doctor_id', $this->doctor_id)
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
            ->get();

        $bookedTimes = $bookedAppointments->map(fn($appt) => substr($appt->appointment_time, 0, 5))->toArray();
        $totalBookedCount = $bookedAppointments->count();
        $quotaReached = $totalBookedCount >= $this->quota;

        $currentTime = $startTime->copy();
        while ($currentTime->lt($endTime)) {
            $timeStr = $currentTime->format('H:i');
            $isBooked = in_array($timeStr, $bookedTimes, true);

            $available = (! $isBooked) && (! $quotaReached);

            $slots[] = [
                'time' => $timeStr,
                'is_available' => $available,
                'is_booked' => $isBooked,
                'quota_reached' => $quotaReached,
            ];

            $currentTime->addMinutes($duration);
        }

        return [
            'quota' => $this->quota,
            'booked_count' => $totalBookedCount,
            'quota_remaining' => max(0, $this->quota - $totalBookedCount),
            'quota_reached' => $quotaReached,
            'slots' => $slots,
        ];
    }
}
