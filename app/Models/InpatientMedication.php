<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InpatientMedication extends Model
{
    public const STATUS_GIVEN = 'GIVEN';
    public const STATUS_SCHEDULED = 'SCHEDULED';
    public const STATUS_SKIPPED = 'SKIPPED';
    public const STATUS_HELD = 'HELD';

    protected $fillable = [
        'admission_id',
        'medicine_id',
        'prescription_id',
        'nurse_id',
        'administered_at',
        'dose_given',
        'route',
        'status',
        'reason_skipped_or_held',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'administered_at' => 'datetime',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function nurse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }
}
