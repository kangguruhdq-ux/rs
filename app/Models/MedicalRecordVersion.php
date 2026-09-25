<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecordVersion extends Model
{
    protected $fillable = [
        'medical_record_id',
        'version_number',
        'amended_by',
        'amendment_reason',
        'previous_data',
    ];

    protected function casts(): array
    {
        return [
            'previous_data' => 'array',
            'version_number' => 'integer',
        ];
    }

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function amendedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'amended_by');
    }
}
