<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurgeryConsent extends Model
{
    public const STATUS_PENDING = 'PENDING';
    public const STATUS_ACCEPTED = 'ACCEPTED';
    public const STATUS_DECLINED = 'DECLINED';

    protected $fillable = [
        'surgery_id',
        'consent_status',
        'consent_datetime',
        'consenting_person_name',
        'consenting_person_relation',
        'consenting_person_id_number',
        'witness_name',
        'witness_relation',
        'risks_explained',
        'alternatives_explained',
        'notes',
        'attachment_path',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'consent_datetime' => 'datetime',
            'risks_explained' => 'boolean',
            'alternatives_explained' => 'boolean',
        ];
    }

    public function surgery(): BelongsTo
    {
        return $this->belongsTo(Surgery::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
