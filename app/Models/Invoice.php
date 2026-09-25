<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_ISSUED = 'ISSUED';
    public const STATUS_PARTIALLY_PAID = 'PARTIALLY_PAID';
    public const STATUS_PAID = 'PAID';
    public const STATUS_CANCELLED = 'CANCELLED';

    protected $fillable = [
        'invoice_number',
        'patient_id',
        'appointment_id',
        'admission_id',
        'issue_date',
        'due_date',
        'subtotal',
        'discount',
        'tax',
        'total_amount',
        'paid_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isFullyPaid(): bool
    {
        return $this->paid_amount >= $this->total_amount && $this->total_amount > 0;
    }

    public static function generateInvoiceNumber(string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "INV-{$datePart}-";

        $latest = static::where('invoice_number', 'LIKE', "{$prefix}%")
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->invoice_number);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);

        while (static::where('invoice_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }
}
