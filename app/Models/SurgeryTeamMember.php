<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurgeryTeamMember extends Model
{
    public const ROLE_LEAD_SURGEON = 'LEAD_SURGEON';
    public const ROLE_ASSISTANT_SURGEON = 'ASSISTANT_SURGEON';
    public const ROLE_ANESTHESIOLOGIST = 'ANESTHESIOLOGIST';
    public const ROLE_SCRUB_NURSE = 'SCRUB_NURSE';
    public const ROLE_CIRCULATING_NURSE = 'CIRCULATING_NURSE';
    public const ROLE_ANESTHESIA_NURSE = 'ANESTHESIA_NURSE';
    public const ROLE_STAFF = 'STAFF';

    protected $fillable = [
        'surgery_id',
        'user_id',
        'role',
        'notes',
    ];

    public function surgery(): BelongsTo
    {
        return $this->belongsTo(Surgery::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
