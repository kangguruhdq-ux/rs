<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    public const TYPE_CONSULTATION = 'CONSULTATION';
    public const TYPE_MEDICINE = 'MEDICINE';
    public const TYPE_LAB = 'LAB';
    public const TYPE_RADIOLOGY = 'RADIOLOGY';
    public const TYPE_BED = 'BED';
    public const TYPE_PROCEDURE = 'PROCEDURE';
    public const TYPE_OTHER = 'OTHER';

    protected $fillable = [
        'invoice_id',
        'item_type',
        'item_name',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
