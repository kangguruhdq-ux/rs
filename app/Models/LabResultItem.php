<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabResultItem extends Model
{
    protected $fillable = [
        'lab_result_id',
        'parameter',
        'result_value',
        'unit',
        'reference_range',
        'abnormal_flag',
        'notes',
    ];

    public function labResult(): BelongsTo
    {
        return $this->belongsTo(LabResult::class);
    }
}
