<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineStockMovement extends Model
{
    public const TYPE_RECEIVE = 'RECEIVE';
    public const TYPE_DISPENSE = 'DISPENSE';
    public const TYPE_RETURN = 'RETURN';
    public const TYPE_DAMAGE = 'DAMAGE';
    public const TYPE_EXPIRED = 'EXPIRED';
    public const TYPE_ADJUSTMENT = 'ADJUSTMENT';

    protected $fillable = [
        'medicine_id',
        'type',
        'before_stock',
        'quantity',
        'after_stock',
        'reference_number',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'before_stock' => 'integer',
            'quantity' => 'integer',
            'after_stock' => 'integer',
        ];
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
