<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use SoftDeletes;

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_CONFIRMED = 'CONFIRMED';
    public const STATUS_CHECKED_IN = 'CHECKED_IN';
    public const STATUS_IN_CONSULTATION = 'IN_CONSULTATION';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_CANCELLED = 'CANCELLED';
    public const STATUS_NO_SHOW = 'NO_SHOW';
    public const STATUS_REJECTED = 'REJECTED';

    protected $fillable = [
        'booking_code',
        'patient_id',
        'doctor_id',
        'clinic_id',
        'doctor_schedule_id',
        'appointment_date',
        'appointment_time',
        'slot_lock_key',
        'queue_number',
        'queue_index',
        'complaint',
        'status',
        'checked_in_at',
        'called_at',
        'completed_at',
        'cancellation_reason',
        'cancelled_by',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'checked_in_at' => 'datetime',
            'called_at' => 'datetime',
            'completed_at' => 'datetime',
            'queue_index' => 'integer',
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

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(DoctorSchedule::class, 'doctor_schedule_id');
    }

    public function queue(): HasOne
    {
        return $this->hasOne(Queue::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(AppointmentStatusHistory::class);
    }

    public function medicalRecord(): HasOne
    {
        return $this->hasOne(MedicalRecord::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateBookingCode(string $date): string
    {
        $datePart = str_replace('-', '', $date);
        $prefix = "APPT-{$datePart}-";

        $latest = static::withTrashed()
            ->where('booking_code', 'LIKE', "{$prefix}%")
            ->orderBy('booking_code', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->booking_code);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%06d', $prefix, $next);

        while (static::withTrashed()->where('booking_code', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%06d', $prefix, $next);
        }

        return $candidate;
    }

    public function getFormattedStatusAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_CONFIRMED => 'Terkonfirmasi',
            self::STATUS_CHECKED_IN => 'Check-in (Menunggu Antrean)',
            self::STATUS_IN_CONSULTATION => 'Sedang Konsultasi',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_NO_SHOW => 'Tidak Hadir',
            self::STATUS_REJECTED => 'Ditolak',
            default => $this->status,
        };
    }
}
