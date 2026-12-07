<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurgeryRecord extends Model
{
    protected $fillable = [
        'surgery_id',
        'actual_start_time',
        'actual_end_time',
        'procedure_performed',
        'findings',
        'procedure_notes',
        'complications',
        'estimated_blood_loss_ml',
        'specimen_info',
        'drain_info',
        'implant_info',
        'post_op_instructions',
        'operator_confirmed_at',
        'operator_confirmed_by',
    ];

    protected function casts(): array
    {
        return [
            'actual_start_time' => 'datetime',
            'actual_end_time' => 'datetime',
            'operator_confirmed_at' => 'datetime',
            'estimated_blood_loss_ml' => 'integer',
        ];
    }

    public function surgery(): BelongsTo
    {
        return $this->belongsTo(Surgery::class);
    }

    public function operatorConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_confirmed_by');
    }
}
