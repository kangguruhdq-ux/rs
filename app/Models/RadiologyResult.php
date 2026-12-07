<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RadiologyResult extends Model
{
    protected $fillable = [
        'radiology_order_id',
        'findings',
        'impression',
        'radiologist_name',
        'file_path',
        'is_verified',
        'verified_by',
        'verified_at',
        'is_amended',
        'amendment_reason',
        'original_findings',
        'original_impression',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_amended' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(RadiologyOrder::class, 'radiology_order_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
